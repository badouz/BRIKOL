# BRIKOL

Application Laravel 12 avec vues Blade, sans React ni dépendance npm. Le dépôt contient un espace d’administration (`/admin`) et un espace utilisateur (`/espace-utilisateur`), avec inscription et connexion.

## Prérequis

- PHP 8.2 ou plus
- Composer

## Installation

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Ouvrir ensuite `http://127.0.0.1:8000`. La base SQLite est configurée par défaut. Les nouveaux comptes sont créés avec le rôle `user`.

## Cahier de tâches étudiants

Le PDF [BRIKOL — tâches étudiants](docs/BRIKOL-taches-etudiants.pdf) contient une tâche commune de migrations à réaliser par tous, puis des missions individuelles distinctes à attribuer aux étudiants. Les livraisons se font par branches et Pull Requests.

## Accès administrateur

Pour promouvoir un compte existant, modifiez son rôle dans la base de données :

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@exemple.com';
```

L’espace admin est réservé au rôle `admin`. Les comptes standards sont dirigés vers `/espace-utilisateur`.
