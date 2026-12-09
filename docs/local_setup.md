# Installation locale et fichiers privés

Guide détaillé lié depuis le [README](../README.md). Il couvre la prévisualisation des écrans et le premier test de connexion PDO. Les deux branches contiennent PHP depuis la fusion du 19/11, sans garantie d'égalité de leurs derniers commits.

## Lancement local

### Choisir la version du projet

Depuis la fusion du 19/11/2026, les deux branches contiennent la version PHP :

| Branche | Version | Lancement |
| --- | --- | --- |
| `main` | Huit pages PHP avec inclusions partagées | Serveur PHP local nécessaire |
| `dev` | Version PHP intégrée depuis `main` | Serveur PHP local nécessaire |

Le checkpoint HTML du 29/10 reste consultable au commit `c453c1c`. Les deux branches utilisent désormais les mêmes commandes de lancement. Le workflow des prochaines intégrations reste à convenir avec le groupe.

### Premier lancement de la version PHP pour un membre du groupe

Prévoir Git et un interpréteur PHP CLI installé. Référence testée sur la machine de Steve : PHP 8.3.14 ; utiliser une version PHP 8.3 maintenue à jour pour rester proche de cet environnement. Aucun MySQL/MariaDB, service Apache, Composer, npm, compte utilisateur ou fichier de configuration privé n’est requis pour le rendu actuel.

Dans un terminal, télécharger la branche PHP dans le dossier de son choix :

```text
git clone --branch main https://github.com/SP-MMIBdx/M2-weux-projet-dev-ux.git bino-php
cd bino-php
php -v
php -S 127.0.0.1:8000 -t frontend/public
```

Les deux dernières commandes fonctionnent dans PowerShell, Terminal macOS et les shells Linux si `php` est dans le PATH. Si la commande est inconnue, PHP doit être installé ou son chemin déclaré. L’exemple Windows ci-dessous utilise le chemin complet de l’exécutable sur la machine de Steve.

Le projet n’a pas besoin d’être placé dans `C:\wamp64\www`. Sur la machine de Steve, les chemins ont trois rôles distincts :

| Chemin | Rôle |
| --- | --- |
| `D:\University\Github\M2-weux-projet-dev-ux\M2-weux-projet-dev-ux` | Racine du dépôt, depuis laquelle lancer le serveur |
| `C:\wamp64\bin\php\php8.3.14\php.exe` | Programme PHP installé par Wampserver ; aucun fichier du projet à y copier |
| `frontend/public` dans le dépôt | Racine HTTP définie par `-t` ; fichiers publics servis au navigateur |

Chaque membre conserve son clone où il le souhaite et utilise son propre exécutable PHP. Le serveur intégré fonctionne indépendamment du DocumentRoot Apache de Wampserver ; ce README ne configure pas Apache.

```powershell
& "C:\wamp64\bin\php\php8.3.14\php.exe" -S 127.0.0.1:8000 -t frontend/public
```

Ouvrir [l’accueil](http://127.0.0.1:8000/), [le flux parrain](http://127.0.0.1:8000/fluxparrain.php) ou [la connexion](http://127.0.0.1:8000/login.php). Garder le terminal ouvert, rafraîchir manuellement et arrêter avec Ctrl+C. Les services WAMP/MySQL ne sont pas nécessaires à cette étape.

`-S` lance le serveur de développement et `-t frontend/public` limite les fichiers servis à la racine publique ; lancer la commande depuis la racine du dépôt. `127.0.0.1` désigne la machine du membre du groupe : chacun ouvre sa propre adresse locale. Si le port 8000 est occupé, utiliser 8001 dans la commande et dans l’adresse du navigateur. Ce serveur reste destiné aux essais locaux.

Vérification simple : accueil avec logo, connexion, inscription depuis les deux choix de rôle et FAQ accessibles ; rôle initial correct et boutons de soumission désactivés. Si du PHP brut s’affiche, que le fichier est téléchargé ou que la page est ouverte depuis `file://`, vérifier que l’adresse utilise bien le serveur PHP. Les pages fictives ne permettent pas encore de créer un compte ou sauvegarder un profil.

Pour récupérer une mise à jour dans une copie existante : vérifier `git status`, puis, si le travail local est sauvegardé et l’arbre propre, `git fetch origin`, `git switch main` et `git pull --ff-only`. En cas de divergence ou de travail local en attente, s’arrêter pour décider de son intégration ; aucune commande de réinitialisation n’est nécessaire au lancement.

### Consulter le checkpoint statique sans toucher à la copie PHP

Une seconde copie est possible dans un autre dossier :

```text
git clone https://github.com/SP-MMIBdx/M2-weux-projet-dev-ux.git bino-static
cd bino-static
git switch --detach c453c1c
php -S 127.0.0.1:8001 -t frontend/public
```

Ouvrir `http://127.0.0.1:8001/index.html`. Cette copie détachée permet de consulter l’ancien checkpoint HTML. PHP y sert les fichiers statiques. Les branches actuelles utilisent des pages PHP.

Le serveur PHP exécute désormais les huit pages. Live Server et les URL `file://` ne permettent pas cette exécution. Le changement de prévisualisation du 28/10, puis la suppression du chargement JavaScript des fragments le 29/10, sont détaillés dans le [journal](dev_log.md). Aucun changement d’environnement ni build requis.

Le serveur fournit les fichiers ; le navigateur exécute JavaScript. Aucun build ni installation de dépendances applicatives n’est nécessaire. Dans l’émulation mobile des outils de développement, utiliser « Fit to window » pour voir l’intégralité du viewport simulé.

## Base MySQL et premier test PDO

1. Pour créer la base sur une nouvelle installation, importer `backend/sql/schema.sql` dans phpMyAdmin avec un compte d’administration MySQL. Le script crée `bino`, sélectionne la base, crée les tables et insère les catalogues.
2. Toujours avec le compte d’administration, créer le compte applicatif local et lui donner accès au catalogue des villes. Garder le mot de passe généré dans un emplacement privé.

   ```sql
   -- Crée le compte local et autorise la lecture du catalogue des villes.
   CREATE USER 'bino_app'@'127.0.0.1' IDENTIFIED BY RANDOM PASSWORD;
   GRANT SELECT ON bino.university_cities TO 'bino_app'@'127.0.0.1';
   ```

3. Copier `backend/config/database.local.php.example` vers `backend/config/database.local.php`, puis renseigner le mot de passe de `bino_app` dans la copie locale. Vérifier que le pilote `pdo_mysql` est chargé avec `php --ri pdo_mysql`.
4. Depuis la racine du dépôt, lancer `php -l backend/db.php`, puis coller le bloc suivant dans PowerShell.

   ```powershell
   @'
   <?php
   // Ouvre la connexion et lit le catalogue autorisé.
   require 'backend/db.php';
   $pdo = connectDatabase();
   $cities = $pdo->query('SELECT label FROM university_cities ORDER BY label');

   foreach ($cities as $city) {
       echo $city['label'], PHP_EOL;
   }

   // Contrôle le refus attendu avec le droit de lecture initial.
   try {
       $pdo->query('SELECT id FROM users LIMIT 1');
       echo 'Accès à users autorisé.', PHP_EOL;
   } catch (PDOException $exception) {
       if (($exception->errorInfo[1] ?? null) !== 1142) {
           throw $exception;
       }

       echo 'Accès à users refusé (MySQL 1142).', PHP_EOL;
   }
   '@ | php
   ```

Le catalogue initial doit afficher Bordeaux, Paris et Poitiers. Le refus `1142` est attendu tant que `bino_app` a seulement le droit de lire le catalogue des villes. Après l’ajout des droits d’inscription, adapter le contrôle de refus aux privilèges attendus pour cette étape.

## Fichiers privés et exclusions Git

Les règles couvrent ces noms/emplacements, sans créer de base ni implémenter de traitement de données :

| Exclu de Git | Usage |
| --- | --- |
| `backend/config/*.local.php` | Configuration personnelle, notamment `database.local.php` et futurs identifiants |
| `.env` et `.env.*` | Éventuels secrets, à tout niveau ; aucun chargement .env implémenté |
| `backend/logs/` | Journaux locaux |
| `backend/sql/private/` | Emplacement réservé aux exports/sauvegardes contenant des données privées |
| `*.sqlite`, `*.sqlite3` | Fichiers de bases locales éventuelles ; SQLite non utilisé actuellement |

Les modèles `.env.example`, `.env.*.example` et `database.local.php.example` restent versionnables et doivent contenir uniquement des exemples sans vrais secrets. `backend/db.php` et `backend/sql/schema.sql` restent partagés : code et structure, sans identifiants ni données privées. Un export SQL placé ailleurs que dans le dossier privé n’est pas automatiquement ignoré ; ne pas y ajouter de données réelles.

`.gitignore` évite l’ajout ordinaire de fichiers non suivis correspondant aux règles. Il ne masque pas les dossiers dans l’éditeur, ne retire pas les fichiers déjà suivis et ne protège pas les URL. La séparation HTTP repose sur `frontend/public/` ; configuration et fichiers privés restent hors de cette racine. Vérifier `git status` avant staging : aucun motif de nommage ne détecte un secret collé dans un fichier suivi.
