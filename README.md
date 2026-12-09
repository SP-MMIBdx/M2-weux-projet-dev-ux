# Binô — Projet UX / Développement M2 WEUX

Application de parrainage pour faciliter l'intégration des étudiants étrangers. Nom de travail à valider avec le groupe. **Équipe :** Alexandre, Ange et Steve.

## État du projet

Au 08/12/2026 : huit écrans PHP avec données fictives, interactions de formulaire et footer partagé. La base locale `bino` contient les neuf tables du premier schéma ; structures et catalogues vérifiés par Steve dans phpMyAdmin. Réimport complet et tests de comportement des contraintes encore ouverts. PDO, comptes, authentification et sauvegarde des profils restent à implémenter. La cloche Notifications est une entrée de démonstration désactivée.

**Prochaine étape :** compte MySQL applicatif limité et première lecture PDO. Voir les [priorités](docs/plan_dev.md#priorités-actuelles) et les [vérifications](docs/dev_log.md).

**Stack :** PHP 8, HTML/CSS, JavaScript ES2017 et zxcvbn-ts local à l'inscription ; MySQL et accès PDO prévu. Aucun framework, ORM ou build frontend.

## Lancement local

Depuis la racine du dépôt, avec PHP installé et accessible dans le PATH :

```text
php -S 127.0.0.1:8000 -t frontend/public
```

Ouvrir [l'accueil](http://127.0.0.1:8000/). Ctrl+C arrête le serveur. Le rendu actuel ne nécessite pas de connexion MySQL ; les formulaires ne sauvegardent rien. Live Server et `file://` n'exécutent pas PHP.

`main` est la branche de travail actuelle ; `dev` contient aussi PHP depuis le 19/11. L'ancien checkpoint HTML est au commit `c453c1c`. Pour cloner, configurer PHP/Wamp, changer de port ou consulter ce checkpoint : [guide local](docs/local_setup.md).

## Organisation et précautions

- `frontend/public/` : seule racine HTTP, pages et assets publics.
- `backend/` : inclusions, SQL et future connexion PDO, hors racine publique.
- `backend/sql/schema.sql` : schéma reproductible et catalogues, sans données personnelles. Son exécution sur une base neuve reste à tester.
- Configuration personnelle `backend/config/*.local.php`, secrets et exports privés exclus de Git. Détails et limites dans le [guide local](docs/local_setup.md#fichiers-privés-et-exclusions-git). Vérifier `git status` avant staging.

## Documentation

| Document | Usage |
| --- | --- |
| [Documentation technique](docs/documentation_technique.md) | Produit, décisions fonctionnelles, scénarios, lots et interactions client. |
| [Plan de développement](docs/plan_dev.md) | Prochaines étapes, travail accompagné, conventions et schémas visuels. |
| [Journal](docs/dev_log.md) | Jalons, vérifications et limites ; lien vers l'historique détaillé. |
| [Sécurité et confidentialité](docs/security_privacy.md) | Contrôles à appliquer aux fonctionnalités construites. |
| [Wireframes V1](docs/wireframes/WIREFRAME_V1.pdf) | Référence fonctionnelle des premiers écrans. |
| [AGENTS.md](AGENTS.md) | Point d'entrée des agents. |

La publication sur Azraël et son URL vérifiée restent à préparer.
