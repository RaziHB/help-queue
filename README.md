# Help Queue

Petite application Laravel de file d'attente d'aide : les étudiants demandent de l'aide sur un sujet, et le formateur traite les demandes dans l'ordre.

## Installation

Prérequis : PHP, Composer et Node.js installés.

```bash
git clone <url-de-votre-depot> help-queue
cd help-queue
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
composer run dev
```

L'application est ensuite disponible sur http://localhost:8000.

## Remarques

- Le fichier de base de données SQLite (`database/database.sqlite`) n'est pas versionné dans Git. Lors de `php artisan migrate`, Laravel propose de le créer : répondre **yes**.
- `--seed` remplit la base avec 5 sujets (Git, Laravel, Blade, Database, Setup) et 8 tickets de démonstration.
- La file d'attente au format JSON est disponible sur `/queue.json`.
