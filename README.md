# FrenchMML

## Run locally (English)

### Requirements

- Windows
- [Laragon](https://laragon.org/) with PHP and MySQL
- Git

### 1. Get the project

Clone the repository, or open a terminal in the existing project folder:

```powershell
git clone git@github.com:Z0luu/FrenchMML.git
cd FrenchMML
```

### 2. Configure PHP and Laragon

1. Install and open Laragon. If PHP is not installed, use Laragon's **Quick add** menu to install a PHP version.
2. In Laragon, select **Start All** to start the web server and MySQL.
3. Open Laragon's terminal and check that PHP is available:

   ```sh
   php -v
   ```

4. Make sure the `pdo_mysql` PHP extension is enabled. You can check with:

   ```sh
   php -m
   ```

   The output should include `pdo_mysql`.

### 3. Create and initialize the database

The application uses these defaults: host `localhost`, database `fmml`, user `root`, and an empty password. These match a default Laragon installation.

In Laragon's terminal, create the database and import its schema:

```sh
mysql -u root -e "CREATE DATABASE fmml CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root fmml < database/schema.sql
```

> **Warning:** `database/schema.sql` drops and recreates the project's tables. Import it only into a local development database that can be reset; importing it again deletes data in those tables.

If your MySQL credentials differ, set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` in the environment where you run PHP.

### 4. Start the application

From the project root, run:

```sh
php -S localhost:8000
```

Open [http://localhost:8000/public/mainlist.php](http://localhost:8000/public/mainlist.php) or [http://localhost:8000/public/leaderboard.php](http://localhost:8000/public/leaderboard.php) in your browser. Leave the terminal running while you use the application.

---

## Lancer le projet en local (français)

### Prérequis

- Windows
- [Laragon](https://laragon.org/) avec PHP et MySQL
- Git

### 1. Récupérer le projet

Clonez le dépôt, ou ouvrez un terminal dans le dossier du projet existant :

```powershell
git clone git@github.com:Z0luu/FrenchMML.git
cd FrenchMML
```

### 2. Configurer PHP et Laragon

1. Installez et ouvrez Laragon. Si PHP n'est pas installé, utilisez le menu **Quick add** de Laragon pour installer une version de PHP.
2. Dans Laragon, cliquez sur **Start All** pour démarrer le serveur web et MySQL.
3. Ouvrez le terminal Laragon et vérifiez que PHP est disponible :

   ```sh
   php -v
   ```

4. Vérifiez que l'extension PHP `pdo_mysql` est activée :

   ```sh
   php -m
   ```

   La sortie doit contenir `pdo_mysql`.

### 3. Créer et initialiser la base de données

Par défaut, l'application utilise l'hôte `localhost`, la base `fmml`, l'utilisateur `root` et un mot de passe vide. Ces valeurs correspondent à une installation Laragon par défaut.

Dans le terminal Laragon, créez la base et importez son schéma :

```sh
mysql -u root -e "CREATE DATABASE fmml CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root fmml < database/schema.sql
```

> **Attention :** `database/schema.sql` supprime puis recrée les tables du projet. Importez-le uniquement dans une base de développement locale que vous pouvez réinitialiser ; une nouvelle importation efface les données de ces tables.

Si vos identifiants MySQL sont différents, définissez `DB_HOST`, `DB_NAME`, `DB_USER` et `DB_PASSWORD` dans l'environnement depuis lequel vous lancez PHP.

### 4. Démarrer l'application

Depuis la racine du projet, lancez :

```sh
php -S localhost:8000
```

Ouvrez [http://localhost:8000/public/mainlist.php](http://localhost:8000/public/mainlist.php) ou [http://localhost:8000/public/leaderboard.php](http://localhost:8000/public/leaderboard.php) dans votre navigateur. Laissez le terminal ouvert pendant l'utilisation de l'application.
