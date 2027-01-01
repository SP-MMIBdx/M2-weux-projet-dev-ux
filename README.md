# Binô — Projet UX / Développement M2 WEUX

Application de parrainage pour faciliter l'intégration des étudiants étrangers. Nom de travail à valider avec le groupe. **Équipe :** Alexandre, Ange et Steve.

## État du projet

Au 01/01/2027 : huit écrans PHP encore à données fictives. L’inscription prépare session/CSRF, valide les six champs et affiche les erreurs serveur ; essais ciblés consignés dans le journal, revue navigateur/accessibilité après POST encore à compléter. Le schéma de huit tables et les essais SQL/PDO du 16/12 sont conservés. Soumission désactivée ; aucun compte créé, hachage, authentification ou profil persistant.

**Prochaine étape :** terminer la revue des retours après POST et convenir du succès de validation seule, puis préparer les dépendances avant création de compte. Voir les [priorités](docs/plan_dev.md#priorités-actuelles), le [plan PHP temporaire](docs/plan_php.md) et les [preuves de validation](docs/dev_log.md).

**Stack :** PHP 8, HTML/CSS, JavaScript ES2017 et zxcvbn-ts local à l'inscription ; MySQL et première connexion PDO vérifiée. Aucun framework, ORM ou build frontend.

## Lancement local

Depuis la racine du dépôt, avec PHP installé et accessible dans le PATH :

```text
php -S 127.0.0.1:8000 -t frontend/public
```

Ouvrir [l'accueil](http://127.0.0.1:8000/). Ctrl+C arrête le serveur. Le rendu actuel ne nécessite pas de connexion MySQL ; les formulaires ne sauvegardent rien. Live Server et `file://` n'exécutent pas PHP.

`main` est la branche de travail actuelle ; `dev` contient aussi PHP depuis le 19/11. L'ancien checkpoint HTML est au commit `c453c1c`. Pour cloner, configurer PHP/Wamp, changer de port ou consulter ce checkpoint : [guide local](docs/local_setup.md).

## Organisation et précautions

- `frontend/public/` : seule racine HTTP, pages et assets publics.
- `backend/` : inclusions, SQL et connexion PDO, hors racine publique.
- `backend/sql/schema.sql` : schéma reproductible et catalogues, sans données personnelles. Import local réussi rapporté par Steve le 16/12 ; portée des essais dans le journal.
- Configuration personnelle `backend/config/*.local.php`, secrets et exports privés exclus de Git. Détails et limites dans le [guide local](docs/local_setup.md#fichiers-privés-et-exclusions-git). Vérifier `git status` avant staging.

## Documentation

| Document | Usage |
| --- | --- |
| [Documentation technique](docs/documentation_technique.md) | Produit, décisions fonctionnelles, scénarios, lots et interactions client. |
| [Plan de développement](docs/plan_dev.md) | Prochaines étapes, travail accompagné, conventions et schémas visuels. |
| [Plan PHP](docs/plan_php.md) | Document temporaire pour échange avec l’enseignant ; à retirer après intégration des retours. |
| [Journal](docs/dev_log.md) | Jalons, vérifications et limites ; lien vers l'historique détaillé. |
| [Sécurité et confidentialité](docs/security_privacy.md) | Contrôles à appliquer aux fonctionnalités construites. |
| [Wireframes V1](docs/wireframes/WIREFRAME_V1.pdf) | Wireframe fonctionnel initial. |
| [Maquettes V2 — Lilas & citron, composants et écrans](docs/wireframes/MAQUETTES_V2_LILAS_CITRON.pdf) | Référence colorée actuelle : composants, Accueil et Flux étudiant en ordinateur/mobile. |
| [AGENTS.md](AGENTS.md) | Point d'entrée des agents. |

Publication différée : terminer et vérifier le checkpoint local compte/profil et les contrôles de sécurité applicables avant choix d’hébergement. Azraël et l’option Vercel restent ouvertes ; compatibilité PHP/MySQL et workflow traçable à évaluer ensuite. Aucune publication confirmée.
