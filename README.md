# TaskFlow Backend (PHP / PDO / MySQL)

Backend API du projet **TaskFlow** développé en PHP avec **PDO** et connecté à la base de données MySQL `taskflow`, utilisé par l'application mobile Flutter (`taskflow_mobile`).

## Structure du projet
- `config/database.php` : configuration de la connexion PDO à MySQL (`taskflow`)
- `controllers/` : `AuthController.php`, `TaskController.php`
- `models/` : `User.php`, `Task.php`
- `middleware/AuthMiddleware.php` : gestion et vérification des tokens API
- `routes/api.php` : définition des routes de l'API
- `public/` : point d'entrée (`index.php`) et `.htaccess`
- `database/taskflow.sql` : script SQL de la base `taskflow` (`users`, `tasks`, `api_tokens`)
- `docs/openapi.yaml` : spécification de l'API

## Installation et connexion à la base de données
1. Placer le dossier du projet dans `C:\xampp\htdocs\TaskFlow` et démarrer **Apache** et **MySQL** via XAMPP.
2. Créer la base de données `taskflow` dans phpMyAdmin puis importer `database/taskflow.sql`.
3. Vérifier les paramètres de connexion dans `config/database.php` (`taskflow`, hôte, utilisateur et mot de passe).
4. Configurer l'URL de base de l'API côté Flutter (`taskflow_mobile`) selon l'environnement de test.

## Dépôt Flutter associé
- Application mobile : https://github.com/hmadjalila256-stack/taskflow_mobile
