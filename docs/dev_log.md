# Journal de développement — Binô

Journal synthétique depuis la consolidation du 08/12/2026. Pour le détail des séances du début du projet au 08/12 inclus, consulter l'[historique intégral](dev_log_archive.md), conservé sans modification. Les anciens « prochains travaux » y décrivent leur date, pas les priorités actuelles.

Le [plan](plan_dev.md) centralise le travail restant, la [documentation technique](documentation_technique.md) les règles produit et `backend/sql/schema.sql` les contraintes écrites. Pour une nouvelle entrée : date, résultat, auteur, vérification réellement effectuée et limites. Distinguer proposition, code écrit et exécution confirmée ; ne pas recopier une checklist entière.

## Jalons et limites conservés

| Période | Résultat et éléments de vérification |
| --- | --- |
| Octobre — prototype et migration PHP | Huit écrans, SVG et composants CSS construits depuis les wireframes ; migration vers inclusions privées et racine `frontend/public/`. Lint/rendu/liens et essais ciblés de navigation, clavier et largeurs 320/375/768/1280 px consignés dans l'archive. Ces résultats ne valent pas recette de la version actuelle. |
| 12/11 — JavaScript | Révélation, confirmations, compteurs, sélections et estimation locale zxcvbn-ts. Chargement limité à quatre pages, bibliothèque à l'inscription ; contrôle ES2017 et JSDoc applicatif, rendu des huit pages et interactions ciblées dans le navigateur visible. Aucun formulaire soumis. Revue HTML/CSS en lecture seule ensuite : navigateur expiré, annonces et recette complète restées ouvertes. |
| 19/11 — branches et rendu | PHP intégré à `dev` (PR #6) ; `main` reste la branche courante, checkpoint HTML `c453c1c`. Checklist du rendu et documentation technique actualisées ; publication Azraël non confirmée. |
| 23/11 — revue zxcvbn-ts | Selon le rapport de l'agent JS : fichiers identiques aux artefacts npm avec SHA-512 vérifiés ; core 4.2.0, common 4.1.3, traductions FR 4.1.2, fastest-levenshtein 1.0.16, dictionary-compression 3.0.1. Requêtes OSV sans avis applicable aux cinq versions, CVE-2023-34109 hors plage. Aucun stockage/transfert de mot de passe trouvé en source ; trace réseau complète indisponible. Exemples ordinaires 7–9 ms, exemple complexe ~1,25 s ; estimation bornée à 256 unités UTF-16, sans tronquer le vrai champ. Revue ciblée, pas preuve de sécurité. Mise à jour de score, performance et attribution MIT restent dans le plan. |
| 23/11 — footer et palette | Cloche désactivée ajoutée par Steve avec SVG local, sans CSS supplémentaire ni faux compteur. Steve confirme affichage, absence de débordement à 320/375 px et Tab ; IA contrôle SVG et rendu des huit pages. Cobalt & abricot documenté ; historique détaillé conservé. |
| 24/11 — modèle et environnement | Compte/profil unique dans `users`, champs et règles validés. MySQL Community 9.1.0 à `127.0.0.1:3306`, phpMyAdmin 5.2.1, PHP 8.3.14 ; accès administratif confirmé par Steve. Aucun compte applicatif/PDO confirmé à ce jalon. |
| 07/12 — premier SQL | Steve crée `bino` (`utf8mb4`, `utf8mb4_unicode_ci`), quatre catalogues : villes 3, langues 8, intérêts 6, accompagnement 7. `users` créé ; deux index uniques, contrôle de rôle et FK ville vérifiés en structure/métadonnées. SQL versionné jusqu'à `be283b1`. Tests de rejet et réimport non effectués. |
| 08/12 — schéma initial | Steve crée et contrôle les trois liaisons et `email_verification_tokens` ; neuf tables versionnées jusqu'à `1776bd7`. PK composées, cibles FK, CASCADE utilisateur/RESTRICT catalogues vérifiés en structure ; tokens : PK user_id, hash BINARY(32) unique et suppression en cascade. Réimport et essais effectifs des contraintes restent ouverts. IA propose/relit, Steve exécute et vérifie. |
| 08/12 — palette actuelle | Variables Figma Lilas & Citron appliquées, secondaire ajusté par Steve à #D4FF00. Composants et interactions conservés. Diff relu ; aucune nouvelle recette navigateur ni validation globale des contrastes rapportée pour cette palette. |

## 08/12/2026 — Consolidation documentaire

- À la demande de Steve, l'IA réduit README et plan, ajoute un guide local issu des consignes existantes et remplace le journal courant par cette synthèse. L'historique détaillé est archivé intégralement, avec ses auteurs, incidents, décisions et limites. Les huit diagrammes Mermaid et l'arborescence du plan sont conservés sans changement.
- Le suivi actif regroupe retours Delmas, AJAX/édition/notifications, remarques HTML/CSS, revue de bibliothèque et contrôles SQL encore ouverts. Les consignes d'apprentissage restent applicables ; AGENTS.md oriente vers les sources courantes. La spécification fonctionnelle reste en place, avec statut SQL actualisé ; checklist sécurité corrigée sur l'existence de la base.
- Vérifications de cette passe : comparaison des schémas/archives, liens et ancres locaux, blocs Markdown et espaces Git. Aucun essai applicatif, connexion MySQL ou test navigateur réalisé ; aucun code applicatif, SQL, staging ou commit modifié par cette consolidation.

## 09/12/2026 — Première connexion PHP à MySQL

- Steve crée `bino_app` pour les connexions locales et vérifie avec `SHOW GRANTS` que l’accès aux données est limité à `SELECT` sur `bino.university_cities`. Modèle public sans mot de passe versionné dans `ab5d047`. La configuration renseignée reste ignorée par Git.
- Steve ajoute `connectDatabase()` dans `backend/db.php` (`97104b7`). Vérifications effectuées depuis PHP en ligne de commande. Le lint passe, la lecture renvoie Bordeaux, Paris et Poitiers, et MySQL refuse la lecture de `users` avec le code `1142`.
- Les commandes de préparation et de vérification figurent dans le [guide local](local_setup.md#base-mysql-et-premier-test-pdo). L’IA a rejoué le bloc PowerShell du guide et obtenu les trois villes et le refus `1142`. Le contrôle de refus correspond aux privilèges initiaux. L’inscription et ses droits SQL restent à mettre en œuvre.
