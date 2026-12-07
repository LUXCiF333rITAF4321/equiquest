# EQUIQUEST — API Backend (PHP / Laravel)

Architecture complète du Backend / API REST pour le projet de gestion de centre équestre **EQUIQUEST** (Rôles : Cavalier, Moniteur, Gestionnaire).

## Structure du projet
- `database/migrations/` : Schéma complet de la base de données MySQL (`users`, `chevaux`, `activites`, `seances`, `reservations`, `paiements`, `password_reset_codes`).
- `app/Models/` : Modèles Eloquent et relations.
- `app/Http/Middleware/CheckRole.php` : Middleware de contrôle d'accès par rôle.
- `app/Http/Controllers/Api/` : Contrôleurs métier (`AuthController`, `CavalierController`, `MoniteurController`, `GestionnaireController`).
- `routes/api.php` : Définition de toutes les routes API.

## Installation rapide
1. Créer un projet Laravel vierge : `composer create-project laravel/laravel equiquest-backend`
2. Installer Laravel Sanctum : `composer require laravel/sanctum && php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"`
3. Copier les dossiers `app/`, `database/` et `routes/` de cette archive dans votre projet Laravel.
4. Configurer `.env` avec vos accès MySQL, puis lancer : `php artisan migrate`
5. Démarrer le serveur : `php artisan serve`
