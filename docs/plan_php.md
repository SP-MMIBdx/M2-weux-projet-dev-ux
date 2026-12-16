# Plan d’implémentation PHP — Binô

**16/12/2026 — proposition pour relecture par Steve et échange avec Yannis Delmas.**

**Document temporaire.** Cette synthèse sert à l’échange avec l’enseignant. Le suivi courant reste dans le [plan de développement](plan_dev.md). Après l’échange et l’intégration des retours, reporter les décisions et critères encore utiles dans les documents de référence, puis retirer ce fichier et ses liens ; Git conservera l’historique.

## Objectif et état actuel

Passer du prototype à un parcours local fonctionnel : inscription, vérification d’e-mail, connexion puis sauvegarde et affichage du profil.

Les huit pages PHP existent, mais utilisent encore des données fictives. Le schéma de huit tables et la connexion PDO sont en place ; l’import et les essais ciblés sont consignés dans le [journal](dev_log.md). Les traitements présentés ci-dessous restent à construire.

## Architecture retenue

PHP assure le rendu, la validation, les sessions, les autorisations et les accès MySQL par PDO. Les pages de `frontend/public/` reçoivent les requêtes et affichent les réponses ; les fonctions et la configuration restent dans `backend/`, hors racine publique. Réutiliser `connectDatabase()`, des requêtes préparées et un compte SQL aux droits limités. JavaScript conserve son rôle d’aide à la saisie et assurera ensuite les interactions AJAX. Aucun framework supplémentaire n’est prévu.

## Ordre de réalisation

Chaque étape est expliquée, construite puis vérifiée avant de poursuivre. Les repères P0–P6 servent au suivi ; ils ne décrivent pas des fonctionnalités déjà livrées.

| Étape | Résultat attendu | Validation principale |
| --- | --- | --- |
| P0 — Préparation | Définir les traitements, retours de formulaire, protections de session/CSRF et règles de saisie. | Requête non autorisée rejetée ; décisions techniques explicites. |
| P1 — Validation | Contrôler l’inscription côté PHP sans écriture en base. | Entrées invalides rejetées même sans JavaScript ; erreurs accessibles. |
| P2 — Création du compte | Insérer un compte non vérifié avec mot de passe hashé et rôle contrôlé. | Ligne cohérente, doublons traités, aucun mot de passe en clair ; accès restreint avant vérification. |
| P3 — Vérification d’e-mail | Envoyer un lien valable 24 heures ; remplacer le jeton au renvoi et l’effacer après succès. | Lien valide accepté ; liens faux, expirés, remplacés ou réutilisés refusés ; échec d’envoi traité. |
| P4 — Authentification | Connexion, session autorisée, expiration et déconnexion. | Identifiants incorrects, accès anonyme et accès après déconnexion refusés ; tentatives limitées. |
| P5 — Profil persistant | Charger les catalogues, enregistrer le profil et ses sélections dans une transaction, puis relire les données. | Persistance après reconnexion, rollback sur échec et refus de modifier le profil d’autrui. |
| P6 — Parrainage | Concevoir la table de demandes, construire les transitions PHP, puis brancher AJAX et l’édition sur place. | Autorisations, plafonds et acceptations concurrentes vérifiés ; contacts visibles seulement pendant une relation active. |

P6 dépend d’un nouvel incrément SQL ; il ne bloque pas la construction du parcours compte/profil. Les règles de contact, de matching et de capacité restent définies dans la [documentation technique](documentation_technique.md), avec le schéma relationnel actuel.

## Checkpoint avant déploiement

La publication est différée jusqu’à un parcours compte/profil reproductible localement (P0–P5) et aux vérifications de sécurité applicables : droits SQL, accès aux données, configuration privée, sessions, erreurs et sauvegarde/restauration. Les fonctions non livrées restent désactivées et identifiées. Ce checkpoint ne vaut pas validation de tout le parrainage.

Le choix d’hébergement interviendra ensuite, selon la compatibilité PHP/MySQL et la possibilité de suivre les versions, contrôler les différences et revenir en arrière. Azraël et l’option Vercel restent à évaluer.

Le [plan de développement](plan_dev.md) conserve la prochaine tâche, les arbitrages et la méthode accompagnée. La [checklist sécurité](security_privacy.md) détaille les contrôles ; le journal garde leurs résultats et limites. Steve valide les incréments et garde la main sur staging, commits et envoi de ce plan à l’enseignant.

