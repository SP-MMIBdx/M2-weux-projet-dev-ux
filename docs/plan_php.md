# Plan d’implémentation PHP — Binô

**Version : 16/12/2026 — plan proposé pour relecture par Steve et échange avec Yannis Delmas.** Aucun des traitements ci-dessous n’est implémenté par ce document. L’envoi à l’enseignant n’est pas confirmé.

## Point de départ et objectif

Le schéma de huit tables est versionné dans `backend/sql/schema.sql` ; import et essais ciblés rapportés par Steve dans le [journal](dev_log.md). `backend/db.php` expose `connectDatabase()` avec PDO, exceptions et préparations natives. Le compte applicatif lit uniquement les villes ; son accès à users est refusé comme prévu. Les huit pages PHP rendent encore des données fictives, sans persistance de formulaire.

Construire d’abord un parcours local démontrable : inscription → vérification d’e-mail → connexion → configuration du profil → relecture des données enregistrées. Les [règles produit](documentation_technique.md#31-créer-son-profil) restent la référence ; le [plan général](plan_dev.md#priorités-actuelles) fixe l’ordre et la [checklist sécurité](security_privacy.md) les contrôles transversaux. Le parrainage constitue une étape distincte après ce socle.

## Organisation du code et des échanges

Conserver PHP 8, PDO et JavaScript ES2017, sans framework ni couche générique anticipée. Les identifiants restent en anglais, les commentaires/PHPDoc et documents en français. Proposer les fonctions et leurs fichiers avant chaque incrément ; les nouveaux noms de fichiers ne sont pas encore arrêtés.

| Emplacement | Responsabilité prévue |
| --- | --- |
| `frontend/public/createprofile.php` | Présélection GET du rôle déjà présente ; réception POST, appel de la validation/du traitement et rendu des erreurs ou redirection après succès. |
| `frontend/public/login.php` | Formulaire de connexion, contrôle des identifiants et ouverture de session autorisée. |
| `frontend/public/profileconfiguration.php`, `profil.php` | Charger, modifier puis afficher le profil du compte autorisé. |
| `backend/` | Petites fonctions de validation, accès SQL, sessions/CSRF et vérification d’e-mail, hors racine publique ; sous-fichiers à décider au moment utile. |
| `backend/db.php`, `backend/config/` | Réutiliser la connexion ; garder la configuration personnelle ignorée par Git. |
| Futurs points d’entrée de vérification/renvoi/déconnexion | Pages publiques nécessaires aux requêtes HTTP, avec traitements privés ; noms et contrats à préciser en P0/P3. |

Avant tout HTML, traiter méthode HTTP, session, autorisation et redirection nécessaires. Garder les inclusions fixes existantes. JavaScript aide à saisir ; PHP décide si la requête est recevable. Après une écriture réussie, rediriger pour éviter la répétition du POST au rafraîchissement. Une erreur conserve seulement les champs non sensibles encodés.

## Incréments et critères de passage

### P0 — Préparer les contrats et la protection des formulaires

Avec Steve, nommer les fonctions minimales et décider des réponses succès/erreur, des destinations et du mécanisme de session restreinte avant vérification. Préparer session/cookie et jeton CSRF avant activation des soumissions. Définir la politique serveur de mot de passe, les règles précises d’e-mail et les limites de tentatives/renvois avant leur mise en service ; ne pas déduire une politique du seul score zxcvbn-ts.

**Contrôle :** GET sans effet métier ; POST sans jeton ou avec jeton invalide rejeté. Sur localhost HTTP, documenter la différence avec les cookies Secure obligatoires sous HTTPS lors de la publication.

### P1 — Valider l’inscription sans écrire

Entrées actuelles : `role`, `username`, `email`, `email_confirmation`, `password`, `password_confirmation`. Rejeter types inattendus, tableaux, valeurs absentes, formats/longueurs invalides et confirmations différentes. Convertir les rôles autorisés `etudiant`/`parrain` vers `student`/`mentor` ; normaliser le nom d’utilisateur ASCII en minuscules selon la spécification. Ne pas modifier silencieusement le mot de passe.

**SQL/droits :** aucune écriture, aucun nouveau droit requis. **Contrôle :** saisie recevable reconnue ; données invalides rejetées même sans JavaScript ; erreurs associées aux champs et utilisables au clavier ; aucun mot de passe réaffiché ou journalisé, aucune ligne créée.

### P2 — Créer le compte non vérifié

Réutiliser les données validées, calculer le hash avec `password_hash()` et effectuer un INSERT préparé dans users. Les confirmations ne sont jamais stockées. Traiter les collisions de username/email avec les contraintes uniques, y compris si deux requêtes arrivent ensemble. Conserver les champs de profil et de vérification à leur état initial cohérent.

**Droits :** accorder uniquement les accès nécessaires à ce traitement et les tester avec le compte applicatif ; aucun privilège d’administration/structure. **Contrôle :** une ligne au bon rôle, username normalisé et hash vérifiable ; doublon sans deuxième compte, aucun compte créé sur rejet. Un compte non vérifié ne peut accéder qu’à la vérification/au renvoi et à la déconnexion dans son espace ; aucune configuration/mise en relation autorisée.

### P3 — Vérifier l’adresse e-mail

Générer un jeton aléatoire adapté, ne conserver que son hash dans `email_verification_token_hash` avec `email_verification_token_expires_at`. Durée de 24 heures ; renvoi remplaçant les deux valeurs. Prévoir un moyen d’envoi effectif configurable et son comportement d’échec ; tester les liens localement avec des données fictives sans exposer de jetons dans les journaux partagés.

Après vérification valide, renseigner `email_verified_at` et effacer hash/expiration de manière cohérente. Un lien expiré, remplacé ou déjà consommé ne doit pas revérifier le compte. Définir la transition HTTP et l’autorisation du renvoi en P0/P3 ; les modifications de compte suivent les protections POST/CSRF applicables.

**Contrôle :** bon destinataire, lien valide, faux jeton, expiration, ancien lien après renvoi et seconde utilisation ; échec d’envoi explicite sans prétendre que l’e-mail est parti. Tester les droits SELECT/UPDATE strictement requis et les restrictions du compte non vérifié.

### P4 — Connexion, sessions et déconnexion

Rechercher le compte par le nom d’utilisateur normalisé, vérifier avec `password_verify()`, renouveler l’ID de session et appliquer les restrictions selon vérification/rôle. L’identité et le propriétaire viennent de la session côté serveur. Prévoir expiration, déconnexion effective, limitation des tentatives et erreurs ne révélant pas l’existence d’un compte. La navigation de démonstration actuelle ne protège aucune route.

**Contrôle :** identifiants corrects/incorrects, compte non vérifié, accès direct anonyme, identifiant de session renouvelé, expiration, refus après déconnexion et limitation des tentatives. Accès à la configuration seulement après vérification.

### P5 — Profil persistant et première lecture réelle

Lire les catalogues SQL. Adapter le formulaire aux champs requis et aux deux rôles ; proposer Téléphone puis E-mail et vider le champ non choisi. Valider ville, langues, accompagnement et intérêts par valeurs autorisées, les longueurs et la limite Unicode de description. Mettre à jour la ligne users et ses trois ensembles de liaisons dans une transaction. Ne pas accepter l’ID propriétaire envoyé par le navigateur.

**Contrôle :** sauvegarde puis relecture après nouvelle connexion, ajout/retrait de sélections sans doublon, rollback si une opération échoue, refus des IDs inexistants et du profil d’autrui. La ville peut être NULL après inscription, mais elle est requise pour un profil complet. Aucun contact partagé avant la construction du contrôle de parrainage actif. Tester les états incomplet/complet et le parrain non approuvé avant d’activer leur visibilité.

### P6 — Incrément SQL et PHP de parrainage

Définir avec l’agent SQL la table unique de demandes et de leur issue, les clés, états et transitions, la conservation/suppression et les accès. Les plafonds convenus restent ceux de la [section 3.3](documentation_technique.md#33-demande-de-mise-en-relation). Tester les acceptations concurrentes pour empêcher leur dépassement. À capacité atteinte, la demande reste en attente.

Après validation SQL et traitements PHP autorisés, connecter les actions AJAX puis l’édition sur place. Vérifier accès aux contacts uniquement entre les participants d’un parrainage actif et retrait de cet accès après clôture. Les notifications restent dans leur lot prévu. P6 ne bloque pas P0–P5.

## Checkpoint avant déploiement

**Décision de Steve du 16/12 : publication différée.** L’import SQL local fonctionne ; cela ne suffit pas à démontrer une application persistante. Le premier checkpoint à publier devra au minimum avoir passé P0–P5, avec un parcours local reproductible, contrôles d’accès et erreurs traitées. Le périmètre démontré doit être explicite ; les parcours non livrés restent désactivés et identifiés.

Avant toute exposition, vérifier les points applicables de la checklist : HTTPS/cookies, droits SQL, séparation publique/privée, absence de secrets et d’erreurs internes, dépendances, information utilisateur, sauvegarde/restauration et configuration d’envoi. La revue de provenance des sources reste à faire avec Steve. Ces contrôles ne sont pas une certification générale.

Azraël et l’option Vercel restent des possibilités non évaluées ici. Le choix attend ce checkpoint ; vérifier alors la compatibilité PHP/MySQL et un workflow de déploiement traçable, avec contrôle des différences et retour à une version précédente. Aucune migration d’hébergement, aucun transfert FTP et aucun déploiement ne sont engagés.

## Travail accompagné et preuves

Chaque incrément commence par explication de l’existant, plan et critères observables. Steve saisit et teste les premiers blocs, sauf instruction contraire. Consigner brièvement auteur, résultat, méthode et limites dans le journal ; distinguer code relu, test CLI et essai navigateur. Proposer un commit après validation ; Steve garde staging et commit. Ce plan n’atteste aucun nouveau test et ne fixe pas de date incompatible avec la priorité mémoire.

