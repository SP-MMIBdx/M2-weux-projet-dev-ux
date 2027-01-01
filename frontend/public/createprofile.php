<?php
// Refuse les identifiants de session inconnus du serveur.
ini_set('session.use_strict_mode', '1');

// Accepte l’identifiant de session uniquement par cookie.
ini_set('session.use_only_cookies', '1');

// Configure le cookie de session pour le serveur local HTTP.
session_set_cookie_params([
    'httponly' => true, // Empêche JavaScript de lire le cookie de session.
    'samesite' => 'Lax', // Limite l’envoi du cookie dans les contextes intersites.
    'secure' => false, // Autorise HTTP en local ; activer Secure sur HTTPS.
]);

// Démarre une session ou reprend celle identifiée par le cookie.
session_start();

// Crée un jeton CSRF seulement si la session n’en possède pas encore.
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Prépare la collection des erreurs de validation.
$errors = [];

// Identifie une soumission du formulaire.
$isPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

// Initialise le choix affiché dans le formulaire.
$role = '';

// Initialise le nom d’utilisateur affiché dans le formulaire.
$username = '';

// Initialise les adresses réaffichées dans le formulaire.
$email = '';
$emailConfirmation = '';

// Utilise le rôle de l’URL uniquement lors de l’affichage initial.
if (!$isPost) {
    $role = $_GET['role'] ?? '';

    // Ignore les valeurs hors des deux rôles autorisés pour la présélection.
    if (!in_array($role, ['etudiant', 'parrain'], true)) {
        $role = '';
    }
}

// Vérifie le jeton CSRF avant de traiter les champs soumis.
if ($isPost) {
    $submittedToken = $_POST['csrf_token'] ?? null;

    if (
        !is_string($submittedToken) ||
        !hash_equals($_SESSION['csrf_token'], $submittedToken)
    ) {
        $errors['csrf_token'] = 'La vérification du formulaire a échoué. Réessaie.';
    } else {
        // Contrôle le rôle soumis avant de le convertir pour le serveur.
        $submittedRole = $_POST['role'] ?? null;

        if (
            !is_string($submittedRole) ||
            !in_array($submittedRole, ['etudiant', 'parrain'], true)
        ) {
            $errors['role'] = 'Choisis un type de compte valide.';
        } else {
            // Conserve le rôle validé pour le réaffichage du formulaire.
            $role = $submittedRole;

            // Convertit le choix du formulaire en rôle utilisé côté serveur.
            $accountRole = $submittedRole === 'etudiant' ? 'student' : 'mentor';
        }

        // Lit le nom d’utilisateur et refuse les valeurs absentes ou non textuelles.
        $submittedUsername = $_POST['username'] ?? null;

        if (!is_string($submittedUsername)) {
            $errors['username'] = 'Saisis un nom d’utilisateur valide.';
        } else {
            // Normalise les lettres ASCII en minuscules sans supprimer les espaces.
            $username = strtolower($submittedUsername);

            // Exige de 1 à 24 caractères parmi les lettres ASCII, chiffres, _ et -.
            if (preg_match('/\A[a-z0-9_-]{1,24}\z/', $username) !== 1) {
                $errors['username'] = 'Utilise 1 à 24 caractères : lettres sans accent, chiffres, _ ou -, sans espace.';
            }
        }

        // Lit l’adresse e-mail et sa confirmation.
        $submittedEmail = $_POST['email'] ?? null;
        $submittedEmailConfirmation = $_POST['email_confirmation'] ?? null;

        // Refuse une adresse absente ou non textuelle avant tout traitement.
        if (!is_string($submittedEmail)) {
            $errors['email'] = 'Saisis une adresse e-mail valide.';
        } else {
            // Retire les espaces périphériques sans modifier la casse.
            $email = trim($submittedEmail);

            // Signale la première erreur : absence, longueur ou format.
            if ($email === '') {
                $errors['email'] = 'Saisis ton adresse e-mail.';
            } elseif (strlen($email) > 254) {
                $errors['email'] = 'L’adresse e-mail ne doit pas dépasser 254 caractères.';
            } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                $errors['email'] = 'Saisis une adresse e-mail valide.';
            }
        }

        // Contrôle séparément le type de la confirmation.
        if (!is_string($submittedEmailConfirmation)) {
            $errors['email_confirmation'] = 'Confirme ton adresse e-mail.';
        } else {
            // Applique le même traitement à la confirmation.
            $emailConfirmation = trim($submittedEmailConfirmation);

            // Signale la première erreur : absence, longueur ou format.
            if ($emailConfirmation === '') {
                $errors['email_confirmation'] = 'Confirme ton adresse e-mail.';
            } elseif (strlen($emailConfirmation) > 254) {
                $errors['email_confirmation'] = 'La confirmation ne doit pas dépasser 254 caractères.';
            } elseif (filter_var($emailConfirmation, FILTER_VALIDATE_EMAIL) === false) {
                $errors['email_confirmation'] = 'Saisis une adresse e-mail de confirmation valide.';
            }
        }

        // Compare les deux adresses uniquement si leurs validations ont réussi.
        if (
            !isset($errors['email']) &&
            !isset($errors['email_confirmation']) &&
            $email !== $emailConfirmation
        ) {
            $errors['email_confirmation'] = 'Les adresses e-mail ne correspondent pas.';
        }

        // Lit les mots de passe sans modifier leur contenu.
        $submittedPassword = $_POST['password'] ?? null;
        $submittedPasswordConfirmation = $_POST['password_confirmation'] ?? null;

        // Vérifie le type et l’encodage avant la recherche de caractères de contrôle.
        if (!is_string($submittedPassword)) {
            $errors['password'] = 'Saisis un mot de passe valide.';
        } elseif (!mb_check_encoding($submittedPassword, 'UTF-8')) {
            $errors['password'] = 'Le mot de passe doit être un texte UTF-8 valide.';
        } elseif (preg_match('/\p{Cc}/u', $submittedPassword) !== 0) {
            $errors['password'] = 'Le mot de passe ne doit pas contenir de caractères de contrôle.';
        } else {
            // Compte les points de code Unicode après validation du texte.
            $passwordLength = mb_strlen($submittedPassword, 'UTF-8');

            // Applique les limites convenues sans modifier le mot de passe.
            if ($passwordLength < 15) {
                $errors['password'] = 'Utilise au moins 15 caractères.';
            } elseif ($passwordLength > 128) {
                $errors['password'] = 'Le mot de passe ne doit pas dépasser 128 caractères.';
            }
        }

        // Vérifie le type, l’encodage et les caractères de contrôle de la confirmation.
        if (!is_string($submittedPasswordConfirmation)) {
            $errors['password_confirmation'] = 'Confirme ton mot de passe.';
        } elseif (!mb_check_encoding($submittedPasswordConfirmation, 'UTF-8')) {
            $errors['password_confirmation'] = 'La confirmation doit être un texte UTF-8 valide.';
        } elseif (preg_match('/\p{Cc}/u', $submittedPasswordConfirmation) !== 0) {
            $errors['password_confirmation'] = 'La confirmation ne doit pas contenir de caractères de contrôle.';
        }

        // Compare les valeurs exactes uniquement si les deux champs sont sans erreur.
        if (
            !isset($errors['password']) &&
            !isset($errors['password_confirmation']) &&
            $submittedPassword !== $submittedPasswordConfirmation
        ) {
            $errors['password_confirmation'] = 'Les mots de passe ne correspondent pas.';
        }
    }
}

?>

<!-- Création de compte -->

<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Créer un compte — Binô</title>

    <link rel="stylesheet" href="assets/css/style.css" />
</head>

<body>
    <header class="site-header">
        <?php require __DIR__ . '/../../backend/includes/header.php'; ?>
    </header>
    <main class="auth-page">
        <h1>Crée ton compte</h1>

        <!-- Affiche l’erreur si la vérification du jeton CSRF a échoué. -->
        <?php if (isset($errors['csrf_token'])): ?>
            <p id="registration-error" role="alert">
            <?= htmlspecialchars($errors['csrf_token'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <img class="auth-avatar" src="assets/images/avatar-default.svg" alt="" width="64" height="64" />

        <form class="auth-form" method="post" aria-describedby="registration-note">

            <!-- Transmet le jeton de session pour sa vérification lors du POST. -->
            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>" />

            <p id="registration-note">
                Tous les champs sont obligatoires. Maquette : la création de compte n’est pas encore disponible.
            </p>

            <div class="form-panel">
                <div class="form-field">
                    <label for="register-role">Type de compte</label>
                    <!-- Relie le choix du rôle à son message de validation. -->
                    <select id="register-role" name="role" aria-describedby="register-role-error"
                        aria-invalid="<?= isset($errors['role']) ? 'true' : 'false' ?>" required>
                        <option value="" disabled <?= $role === '' ? 'selected' : '' ?>>Choisis ton type de
                            compte</option>
                        <option value="etudiant" <?= $role === 'etudiant' ? 'selected' : '' ?>>Étudiant
                            accompagné</option>
                        <option value="parrain" <?= $role === 'parrain' ? 'selected' : '' ?>>Parrain</option>
                    </select>
                    <!-- Affiche le message associé au rôle, ou un texte vide sans erreur. -->
                    <p id="register-role-error">
                        <?= htmlspecialchars($errors['role'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>
            </div>

            <div class="form-panel">
                <div class="form-field">
                    <label for="register-username">Nom d’utilisateur</label>
                    <!-- Réaffiche la saisie normalisée et signale une éventuelle erreur serveur. -->
                    <input type="text" id="register-username" name="username" autocomplete="username" maxlength="24"
                        pattern="[A-Za-z0-9_\-]+" autocapitalize="none" spellcheck="false"
                        value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
                        aria-invalid="<?= isset($errors['username']) ? 'true' : 'false' ?>"
                        aria-describedby="register-username-help register-username-feedback" required />
                    <p id="register-username-help">
                        24 caractères maximum, lettres A–Z, chiffres, _ ou -, sans espace.
                    </p>
                    <!-- Affiche l’erreur PHP dans la zone également utilisée par JavaScript. -->
                    <p id="register-username-feedback">
                        <?= htmlspecialchars($errors['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>
            </div>

            <div class="form-panel">
                <div class="form-field">
                    <label for="register-email">Adresse e-mail</label>
                    <!-- Réaffiche l’adresse traitée et indique son état de validation serveur. -->
                    <input type="email" id="register-email" name="email" autocomplete="email" maxlength="254"
                        value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                        aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>"
                        aria-describedby="register-email-error" required />

                    <!-- Affiche l’erreur serveur sans modifier le retour JavaScript de confirmation. -->
                    <p id="register-email-error">
                        <?= htmlspecialchars($errors['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>

                <div class="form-field">
                    <label for="register-email-confirm">Confirmation de l’adresse e-mail</label>
                    <!-- Réaffiche la confirmation et indique son état de validation serveur. -->
                    <input type="email" id="register-email-confirm" name="email_confirmation" autocomplete="email"
                        maxlength="254" value="<?= htmlspecialchars($emailConfirmation, ENT_QUOTES, 'UTF-8') ?>"
                        aria-invalid="<?= isset($errors['email_confirmation']) ? 'true' : 'false' ?>"
                        aria-describedby="register-email-confirm-error register-email-feedback" required />

                    <!-- Affiche l’erreur PHP séparément du retour JavaScript de correspondance. -->
                    <p id="register-email-confirm-error">
                        <?= htmlspecialchars($errors['email_confirmation'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <!-- Réserve cette zone au retour de correspondance pendant la saisie. -->
                    <p id="register-email-feedback"></p>
                </div>
            </div>

            <div class="form-panel">
                <div class="form-field">
                    <label for="register-password">Mot de passe</label>
                    <!-- Signale l’erreur sans réafficher le mot de passe saisi. -->
                    <input type="password" id="register-password" name="password" autocomplete="new-password"
                        aria-invalid="<?= isset($errors['password']) ? 'true' : 'false' ?>"
                        aria-describedby="register-password-help register-password-error register-password-strength"
                        required />

                    <p id="register-password-help">
                        De 15 à 128 caractères. Les espaces sont autorisés.
                    </p>

                    <!-- Affiche uniquement le message d’erreur serveur. -->
                    <p id="register-password-error">
                        <?= htmlspecialchars($errors['password'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <!-- Conserve la zone d’estimation utilisée par zxcvbn. -->
                    <p id="register-password-strength"></p>
                    <button type="button" id="toggle-register-password" class="button button--secondary"
                        aria-controls="register-password" data-hide-label="Masquer le mot de passe">
                        Afficher le mot de passe
                    </button>
                </div>

                <div class="form-field">
                    <label for="register-password-confirm">Confirmation du mot de passe</label>
                    <!-- Signale l’erreur sans réafficher la confirmation saisie. -->
                    <input type="password" id="register-password-confirm" name="password_confirmation"
                        autocomplete="new-password"
                        aria-invalid="<?= isset($errors['password_confirmation']) ? 'true' : 'false' ?>"
                        aria-describedby="register-password-confirm-error register-password-feedback" required />

                    <!-- Affiche uniquement le message d’erreur serveur. -->
                    <p id="register-password-confirm-error">
                        <?= htmlspecialchars($errors['password_confirmation'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <!-- Conserve la zone de correspondance utilisée par JavaScript. -->
                    <p id="register-password-feedback"></p>
                    <button type="button" id="toggle-register-password-confirm" class="button button--secondary"
                        aria-controls="register-password-confirm"
                        data-hide-label="Masquer la confirmation du mot de passe">
                        Afficher la confirmation du mot de passe
                    </button>
                </div>
            </div>

            <button type="submit" class="button" disabled>Créer mon compte</button>

            <a class="button button--secondary" href="login.php">
                Déjà un compte ? Connecte-toi
            </a>
        </form>
    </main>

    <footer class="site-footer">
        <?php require __DIR__ . '/../../backend/includes/footer.php'; ?>
    </footer>

    <script src="assets/js/main.js"></script>
    <script defer src="assets/js/vendor/zxcvbn-ts/core.js"></script>
    <script defer src="assets/js/vendor/zxcvbn-ts/language-common.js"></script>
    <script type="module" src="assets/js/password-strength.mjs"></script>
</body>

</html>
