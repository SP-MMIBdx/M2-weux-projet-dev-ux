# Plan de développement — Binô

## Priorités actuelles

1. Reprendre avec Steve la validation PHP de l’inscription, sans écriture au premier incrément. Le formulaire actuel ne traite pas de POST ; ses valeurs de rôle `etudiant`/`parrain` doivent être contrôlées et converties vers `student`/`mentor`. Valider types scalaires, champs requis, formats, longueurs et confirmations côté serveur ; normaliser le nom d’utilisateur selon la spécification, encoder les retours et ne jamais réafficher/journaliser les mots de passe. Prévoir la protection CSRF avant activation des soumissions. Critères : saisie valide reconnue, entrées absentes/tableaux/invalides rejetées, erreurs accessibles, aucune ligne créée.
2. Après validation du premier bloc, construire l’insertion préparée du compte avec hash de mot de passe et droits applicatifs minimaux, traitement des doublons et état non vérifié. Le schéma révisé (`28e9287`) et son import local sont confirmés par Steve ; ne pas refaire les ajustements déjà réalisés. Étendre et tester les privilèges seulement au moment requis.
3. Construire ensuite génération/renvoi du jeton, expiration à 24 heures et effacement après succès avec les champs intégrés à users. Confirmer le moyen d’envoi effectif des e-mails, puis authentification/sessions, configuration et affichage du profil persistant. Le stockage SQL des champs ne rend pas ces traitements fonctionnels.
4. Prochain incrément SQL, avant les actions de parrainage : modéliser la table unique de demandes et de leur issue, puis tester transitions et plafonds convenus. Ce travail ne bloque pas l’inscription. Le retour à capacité atteinte reste une demande en attente dont l’acceptation est bloquée jusqu’à libération d’une place.

5. Différer le choix de l’hébergement et la publication jusqu’au checkpoint local fonctionnel et aux vérifications PHP/sécurité définis dans le [plan PHP](plan_php.md#checkpoint-avant-déploiement). L’import de la base seul ne suffit pas. Azraël et l’option Vercel restent ouvertes ; compatibilité et workflow traçable seront évalués à ce moment, sans transfert FTP ni déploiement engagé maintenant.

Le [plan d’implémentation PHP](plan_php.md) détaille les incréments P0–P6, les responsabilités des fichiers, opérations SQL, droits et critères de passage. Version française proposée le 16/12 pour relecture par Steve avant envoi par lui à Delmas ; envoi non confirmé. Le mémoire reste prioritaire et les incréments se font par petits blocs accompagnés.

Les décisions de compte/profil sont validées dans la [spécification](documentation_technique.md#31-créer-son-profil). Les types et contraintes réalisés sont dans [schema.sql](../backend/sql/schema.sql). L'environnement local confirmé est MySQL 9.1.0, phpMyAdmin 5.2.1 et PHP 8.3.14. Les résultats et limites restent dans le [journal](dev_log.md).

## Travail restant et retours à conserver

| Sujet | Prochain résultat attendu / dépendance |
| --- | --- |
| Sources de la checklist sécurité — retour Delmas du 16/12 | Prévoir 45–60 min avec Steve lors de la prochaine séance documentaire après le mémoire, avant activation des comptes. Clarifier la provenance de la checklist fournie hors dépôt, l’adaptation au projet et les contributions humaines/IA ; relier chaque rubrique aux passages précis des références OWASP/CNIL et de la documentation PHP pertinente, après lecture et vérification. Distinguer recommandations sourcées, choix propres à Binô et contrôles réellement effectués ; ne pas présenter la liste de liens actuelle comme une vérification de toutes les sources. Créneau exact à fixer, revue non commencée. |
| Profil persistant | Validation PHP, propriétaire issu de la session, CSRF, sauvegarde cohérente des champs et sélections, puis affichage encodé. Prévoir ville, langues et aide proposée côté parrain. Aligner la limite Unicode de description prévue et le compteur UTF-16 actuel. |
| Édition sur place — Delmas 09/11 | Modifier/enregistrer/annuler dans `profil.php` après le premier profil persistant. Annuler restaure les valeurs enregistrées ; un échec conserve le brouillon. |
| Demandes AJAX — Delmas 09/11 | Définir les routes PHP et formats ; autoriser et enregistrer les transitions avant de connecter `fetch()` avec `async`/`await`. Envoi : carte « Ta demande est en attente », détails visibles. Acceptation/refus : seule la carte concernée change, sans rechargement. Commande désactivée pendant l'envoi ; erreur accessible, dernier état confirmé conservé et nouvel essai possible. Retrait et fin de relation suivent leurs règles métier. |
| Notification d'acceptation — lot 2 | Cloche désactivée déjà présente. Construire panneau, données autorisées et lien vers le profil. Affichage connecté et rafraîchissement ouverts ; aucune notification temps réel présumée. |
| Matching et règles métier | Même ville universitaire et langue commune obligatoires. Plafonds et traitement à capacité atteinte arrêtés le 10/12 dans la spécification, à implémenter et tester. Pondération, signalements et suppression des futurs enregistrements partagés restent à préciser ; critères d’approbation manuelle des parrains encore ouverts. |
| HTML/CSS — revue du 12/11 | Annonces de validation et régions vides à vérifier au lecteur d'écran ; séparer les sélecteurs pressés comportant `:has()` ; regroupement des contours de focus facultatif. Préserver les dépendances CSS de voisinage/imbrication des cartes lors de l'AJAX. Mise en forme du retour de robustesse reportée. |
| zxcvbn-ts — revue du 23/11 | Avant vraies inscriptions : mise à jour ciblée du cœur pour les défauts de score signalés, réactivité sur entrées complexes et notice MIT manquante de dictionary-compression. Aucune urgence de sécurité indiquée par cette revue datée ; contrôle des avis lors des mises à jour/déploiement et environ mensuellement pendant le développement actif. |
| Retour Delmas du 14/10 | Revoir avec Steve ARIA/nom de navigation, classes/IDs, présentation des liens, curseurs et pseudo-éléments selon le code actuel. Mermaid, variables d'espacement, retrait du soulignement au survol `.button` et inclusions PHP déjà réalisés ; conserver le focus. Pas de rework global décidé. |
| Navigation et UI | Définir variantes visiteur/étudiant/parrain avec les sessions ; destinations Démarches/mentions légales et éventuels écrans détail, demandes ou récupération d'accès selon besoin. Position du footer sur pages courtes, persistance mobile et avatar de navigation restent des pistes. Aucun burger sans contenu utile. |
| Recette | Refaire les essais pertinents après changement : responsive, clavier/focus, annonces, contrastes, mouvements réduits et navigateurs/appareils. Palette Lilas & Citron appliquée le 08/12 ; pas de validation globale des contrastes rapportée. |
| Hébergement et e-mails | Publication différée jusqu’au checkpoint local et aux contrôles du [plan PHP](plan_php.md#checkpoint-avant-déploiement). Choix Azraël/Vercel à évaluer ensuite, dont compatibilité PHP/MySQL et suivi des versions/différences. [Guide officiel Azraël](https://azrael.sha.univ-poitiers.fr/~ydelmas/documents/poly-azrael.html) à vérifier si retenu. L’envoi des e-mails doit être testé localement avant validation de P3. |

Les anciennes remarques sont des pistes à réévaluer, pas des défauts automatiquement présents. Les demandes fonctionnelles sont détaillées dans la documentation technique ; le tableau sert de suivi sans recopier la spécification.

Références de conception : [Wireframes V1](wireframes/WIREFRAME_V1.pdf) pour le parcours initial ; [Maquettes V2 — Lilas & citron, composants et écrans](wireframes/MAQUETTES_V2_LILAS_CITRON.pdf) pour la référence colorée actuelle d'Accueil et Flux étudiant (ordinateur/mobile) et leurs composants. Les autres écrans ne sont pas couverts par cet export.

## Architecture et responsabilités

PHP assure rendu, validation, sessions, autorisations et PDO/SQL. JavaScript assure les interactions et AJAX ; CSS porte styles, états et animations. Stack volontairement simple, sans framework, ORM ou build. Les données affichées restent fictives jusqu'au raccordement serveur.
```mermaid
flowchart TD
    N0["Navigateur"]
    N1["HTML / CSS / JavaScript"]
    N2["PHP"]
    N3["SQL"]
    N4["MySQL"]
    N0 --> N1
    N1 --> N2
    N2 --> N3
    N3 --> N4
```
## 5. Structure actuelle du dépôt

Les chemins importants restent `frontend/public/` (racine HTTP), `backend/includes/` (fragments privés), `backend/sql/schema.sql` (structure), `backend/db.php` (`connectDatabase()`, première lecture PDO vérifiée) et `backend/config/` (modèle public, secrets locaux ignorés). Commandes et exclusions : [guide local](local_setup.md).

Arborescence applicative conservée ; les nouveaux documents de cette passe sont `docs/local_setup.md` et `docs/dev_log_archive.md`.
```text
/
├── backend/
│   ├── config/
│   │   └── database.local.php.example
│   ├── includes/
│   │   ├── header.php
│   │   └── footer.php
│   ├── sql/
│   │   └── schema.sql
│   └── db.php
├── docs/
│   ├── wireframes/
│   │   └── WIREFRAME_V1.pdf
│   ├── dev_log.md
│   ├── documentation_technique.md
│   ├── plan_dev.md
│   └── security_privacy.md
├── frontend/
│   └── public/
│       ├── assets/
│       │   ├── css/
│       │   │   └── style.css
│       │   ├── images/
│       │   │   ├── .gitkeep
│       │   │   ├── avatar-default.svg
│       │   │   ├── logo.svg
│       │   │   ├── mascot-etudiant.svg
│       │   │   ├── mascot-parrain.svg
│       │   │   └── icons/
│       │   │       └── navigation.svg
│       │   └── js/
│       │       ├── main.js
│       │       ├── password-strength.mjs
│       │       └── vendor/zxcvbn-ts/
│       ├── aide.php
│       ├── createprofile.php
│       ├── fluxetudiant.php
│       ├── fluxparrain.php
│       ├── index.php
│       ├── login.php
│       ├── profil.php
│       └── profileconfiguration.php
├── .gitignore
├── AGENTS.md
└── README.md
```
Les huit pages incluent header et footer par chemins fixes fondés sur `__DIR__`. Les URL d'assets restent relatives à la page. `$showDemoNavigation` est une variante de maquette, sans authentification ni protection d'accès. `main.js` charge sur connexion, inscription, configuration et FAQ ; zxcvbn-ts uniquement à l'inscription.

### Dépendances du rendu PHP et des interactions client
```mermaid
flowchart TD
    Pages["Huit pages PHP"] --> Header["backend/includes/header.php"]
    Pages --> Footer["backend/includes/footer.php"]
    Pages --> CSS["style.css"]
    Pages --> Interactives["Quatre pages interactives"]
    Interactives --> JS["main.js : interactions client"]
    Interactives --> Inscription["Inscription seulement"]
    Inscription --> Strength["password-strength.mjs + zxcvbn-ts"]
    Footer --> Public["Accueil et FAQ"]
    Footer --> Demo["Option de maquette : Démarches désactivé et profil"]
```
## Méthode de développement

Chaque incrément suit un cycle explicable et vérifiable. Les résultats sont consignés brièvement dans le journal ; les fiches pédagogiques détaillées restent hors dépôt et sont produites sur demande à partir du code réellement étudié.
```mermaid
flowchart TD
    N0["Objectif"]
    N1["Explication du fonctionnement"]
    N2["Création des fichiers nécessaires"]
    N3["Développement"]
    N4["Tests"]
    N5["Correction"]
    N6["Documentation"]
    N7["Commit Git"]
    N0 --> N1
    N1 --> N2
    N2 --> N3
    N3 --> N4
    N4 --> N5
    N5 --> N6
    N6 --> N7
```

### Travail accompagné par l’IA et critères de validation

Référence pédagogique : Yannis Delmas, *Méthode de développement d’applications*, septembre 2026, fournie par Steve. Les pratiques suivantes traduisent ses principes pour ce projet ; elles ne constituent pas une attestation de conformité ni une validation par l’enseignant.

- Avant une modification, relire et expliquer le code concerné, puis définir un objectif limité et des critères observables. Pour une modification importante, présenter un plan entre `<plan>` et `</plan>` avant de proposer du code. Clarifier les points ambigus et conserver les noms et libellés existants sauf changement justifié.
- Conserver le rôle de formateur de l’IA : expliquer l’utilité du fichier, ses appelants et ses dépendances, puis les premiers exemples ligne par ligne par petits blocs. Steve les saisit et vérifie le résultat avant de poursuivre, sauf demande explicite contraire. Expliquer les compromis et revenir sur les mécanismes incertains avant de les étendre.
- Garder la stack simple, la mise en page mobile-first et le HTML sémantique. Utiliser les principes WCAG/RGAA comme références de vérification, sans déclarer une conformité à partir de quelques attributs ARIA.
- Après chaque étape, distinguer relecture du code, contrôles automatiques et essais navigateur. Indiquer ce qui a été vérifié, par qui, et ce qui reste à tester. L’accord de l’IA n’est pas une recette fonctionnelle ou utilisateur.
- Préférence de Steve du 29/10 : annoncer explicitement le début et la fin des essais navigateur, afficher le navigateur intégré pour qu’il puisse suivre dans le panneau Browser. Distinguer ces essais des lectures de source/simulations sans interface visible ; conserver l’onglet si Steve le demande. Utiliser Chrome lorsqu’il le demande explicitement.
- Ne pas inclure de secrets ni de données personnelles réelles dans les exemples, échanges ou documents partagés. Les responsabilités, choix et validations restent humains ; les contributions IA sont déclarées.

Pour chaque page ou comportement, préparer une courte liste de critères : contenu attendu, actions et destinations, état de maquette ou fonctionnel, petites/grandes largeurs, navigation clavier et labels, états d’erreur pertinents. Les critères non vérifiés restent ouverts. Une revue avec l’équipe et des utilisateurs représentatifs complétera les contrôles de développement.

Identifiants de fonctions/variables en anglais ; commentaires et documentation en français. Préserver les noms existants sauf changement nécessaire et expliqué. Le code pédagogique reste simple, lisible et commenté.

**Conventions du cours pour les prochains incréments**

- En JavaScript ES8 et en PHP 8, écrire des fonctions courtes à responsabilité unique et documenter les fonctions en JSDoc ou PHPDoc selon le langage. Charger le JavaScript comme module lorsque c’est pertinent, ou différer le chargement d’un script classique avec `defer` si nécessaire. Pour les actions AJAX, utiliser `fetch()` avec `async` et `await`.
- En HTML et CSS, privilégier les éléments sémantiques et les états natifs, avec ARIA lorsque nécessaire. Utiliser des classes liées aux composants, rôles, comportements ou états, ainsi que des variables et l’imbrication CSS lorsqu’elles facilitent la lecture. Vérifier la compatibilité des fonctionnalités CSS dont le rendu ou l’interaction dépend.

Le travail initial directement sur `main` diffère de la recommandation avancée GitHub Flow du support (issue → branche dédiée → pull request → revue → fusion). Le workflow d’équipe sera réexaminé avant les prochaines intégrations communes ; aucune migration de branches n’est réalisée par cette décision documentaire.

---

### Sécurité dès les premières étapes PHP/SQL — 26/10/2026

Demande de Steve : intégrer la sécurité à chaque fonctionnalité dès sa construction. La revue finale de sécurité reste nécessaire, mais ne remplace pas ces contrôles progressifs. Cette liste fixe des critères à implémenter et vérifier ; elle ne décrit pas des protections déjà fonctionnelles.

La [checklist partagée de sécurité et de confidentialité](security_privacy.md), ajoutée le 05/11/2026 à la demande de Steve, regroupe les points transversaux pour l’équipe et ses outils : minimisation des données, accès, entrées/sorties, configuration, tiers, cookies et confidentialité. Le tableau ci-dessous conserve les jalons et critères d’activation ; les résultats réels restent dans le journal avec statut « vérifié / problème trouvé / non applicable / non testé ». Ne pas dupliquer la checklist à chaque incrément ni présenter les fonctions absentes comme sécurisées.

| Étape | Protections à construire | Vérification attendue avant activation |
| --- | --- | --- |
| Premier serveur PHP | Racine HTTP limitée à `frontend/public/`, inclusions avec chemins locaux fixes, configuration et SQL hors racine publique ; secrets exclus de Git. | Vérifier les règles d’exclusion et l’impossibilité de télécharger les fichiers privés par HTTP, en inspectant aussi le contenu de la réponse. |
| Première connexion SQL | PDO et paramètres liés pour les valeurs ; listes de choix autorisés pour tout identifiant SQL dynamique ; compte SQL applicatif avec droits limités, distinct du compte de création du schéma. | Une valeur contenant une apostrophe reste une donnée ; les opérations SQL non autorisées au compte applicatif échouent. |
| Premier formulaire actif | Validation PHP des types, longueurs et valeurs autorisées ; encodage adapté au contexte de sortie, notamment `htmlspecialchars` pour le texte/attribut HTML ; protection CSRF vérifiée côté serveur pour les actions modifiant l’état, via POST. | Tester valeurs absentes, tableaux inattendus, texte trop long, contenu HTML et jeton CSRF absent/invalide ; aucune modification persistée en cas de rejet. JavaScript reste une aide de saisie. |
| Inscription et connexion | `password_hash` / `password_verify`, jamais de mot de passe en clair stocké ou journalisé ; politique de mot de passe serveur explicite ; limitation des tentatives et erreurs de connexion ne révélant pas l’existence d’un compte. | Vérifier empreinte stockée, refus d’identifiants incorrects et limitation effective des tentatives. Le conseil JavaScript actuel ne remplace pas ces contrôles. |
| Sessions et accès aux données | Sessions en mode strict et cookies seulement, renouvellement de l’identifiant après authentification, expiration et déconnexion ; cookies HttpOnly et SameSite, Secure en HTTPS. Autorisation vérifiée côté PHP pour chaque requête selon rôle, propriétaire et état de demande. | Tester visite anonyme, accès au profil d’un autre utilisateur, acceptation d’une demande adressée à un autre parrain, contact avant acceptation et accès après déconnexion. Ne pas se fier aux boutons masqués ni aux IDs reçus du navigateur. |
| Photo facultative et déploiement | Avant activation de l’upload : limites de taille, types réellement vérifiés, noms générés et stockage empêchant l’exécution. Avant exposition : HTTPS, versions maintenues, erreurs détaillées réservées aux journaux privés, absence de secrets dans les logs, sauvegarde et restauration testées. | Vérifier fichiers refusés, absence d’exécution des fichiers déposés, configuration HTTPS/cookies, réponse d’erreur sans détails internes et restauration d’une sauvegarde. |

Les contraintes SQL (clés étrangères, unicité, valeurs autorisées) complètent la validation PHP. Les opérations liées nécessitant une cohérence commune seront regroupées dans une transaction. Les premiers exemples restent simples et expliqués ; aucun framework ou couche de sécurité abstraite ajouté par anticipation. Distinguer protection prévue, code relu et essai réellement effectué dans le journal. La sécurité facilite l’évolution du projet ; la montée en charge demandera aussi des mesures de performances, des index et des requêtes adaptés.

Références : [OWASP — requêtes paramétrées](https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html), [OWASP — protection CSRF](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html), [PHP — sécurité des sessions](https://www.php.net/manual/en/features.session.security.management.php).
## Séquence restante

| Étape | Critère de passage |
| --- | --- |
| Connexion PHP / SQL | Compte applicatif limité, configuration privée, requête préparée et résultat lu ; essais d'opérations refusées. |
| Comptes | Validation serveur et politique de mot de passe explicite, hash, vérification e-mail, connexion/déconnexion et sessions contrôlées. |
| Profils | Sauvegarde autorisée de la ligne `users` et des sélections ; relecture après rechargement. Changement de rôle selon la spécification, sans transformer automatiquement des besoins en offres d'aide. |
| Matching et demandes | Modèle et autorisations définis avant les requêtes ; parcours serveur vérifié, puis branchement AJAX. |
| Notifications et extensions | Lot 2 après les événements persistants ; photos et administration selon les priorités du produit. |
| Publication | HTTPS, versions cibles et configuration privée vérifiés ; pages/assets/interactions contrôlés, sauvegarde/restauration adaptée aux données et URL confirmée dans la documentation technique. |

### Connexion PDO prévue
```mermaid
flowchart TD
    N0["PHP"]
    N1["PDO"]
    N2["requête SQL préparée"]
    N3["MySQL"]
    N0 --> N1
    N1 --> N2
    N2 --> N3
```
### Parcours de demande prévu

Ce schéma pédagogique existant est conservé intact. La mise en relation correspond à la branche acceptée ; les états refus/retrait/fin doivent être définis explicitement dans le futur traitement serveur.
```mermaid
flowchart TD
    N0["Étudiant"]
    N1["consulte un parrain"]
    N2["envoie une demande"]
    N3["demande en attente"]
    N4["parrain accepte ou refuse"]
    N5["mise en relation"]
    N0 --> N1
    N1 --> N2
    N2 --> N3
    N3 --> N4
    N4 --> N5
```
## Repères pédagogiques

Pour chaque nouveau mécanisme, Steve doit pouvoir expliquer son objectif, les fichiers et langages concernés, le trajet des données et la vérification. Fiches personnelles : code étudié, explications ligne par ligne, dépendances, erreurs corrigées et questions de révision ; hors dépôt, sur demande.

### Repères pour chaque nouveau mécanisme
```mermaid
flowchart TD
    N0["Ce que l'on veut faire"]
    N1["Quel langage intervient"]
    N2["Quel fichier intervient"]
    N3["Comment les données circulent"]
    N4["Comment vérifier le résultat"]
    N0 --> N1
    N1 --> N2
    N2 --> N3
    N3 --> N4
```

### Parcours de connexion prévu

```mermaid
flowchart TD
    N0["Formulaire HTML"]
    N1["requête POST"]
    N2["PHP"]
    N3["requête SQL"]
    N4["base de données"]
    N5["résultat"]
    N6["session PHP"]
    N7["page suivante"]
    N0 --> N1
    N1 --> N2
    N2 --> N3
    N3 --> N4
    N4 --> N5
    N5 --> N6
    N6 --> N7
```

### Cycle d'apprentissage

```mermaid
flowchart TD
    N0["Comprendre"]
    N1["Construire"]
    N2["Tester"]
    N3["Documenter"]
    N4["Améliorer"]
    N0 --> N1
    N1 --> N2
    N2 --> N3
    N3 --> N4
```
