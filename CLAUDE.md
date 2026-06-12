# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**product-gesture** — gestion de stock de produits avec gestion clientèle (Laravel 13.8, PHP 8.3+).

## Commands

### Setup initial
```bash
composer run setup
```
Installe les dépendances Composer et NPM, crée le `.env`, génère la clé app, et lance les migrations.

### Développement (serveur + queue + logs + Vite en parallèle)
```bash
composer run dev
```

### Tests
```bash
composer run test          # tous les tests
php artisan test --filter NomDuTest   # un seul test
```

### Linting (Laravel Pint)
```bash
./vendor/bin/pint          # corrige automatiquement
./vendor/bin/pint --test   # vérifie sans modifier
```

### Base de données
```bash
php artisan migrate
php artisan migrate:fresh --seed   # repart de zéro avec les seeders
php artisan db:seed                # seeders uniquement
php artisan db:seed --class=NomDuSeeder
```

### Assets frontend
```bash
npm run dev    # mode watch (Vite)
npm run build  # production
```

## Architecture

### Stack
- **Backend** : Laravel 13.8 / PHP 8.3
- **Frontend** : Tailwind CSS 4 + Vite 8 (via `laravel-vite-plugin`)
- **Tests** : PHPUnit 12
- **Logs** : Laravel Pail (`php artisan pail`)

### Schéma de base de données

| Table | Colonnes clés | Notes |
|---|---|---|
| `users` | name, firstname, email, adress, phone, type | `type` enum : `admin` \| `client` (défaut `client`) |
| `categories` | name | — |
| `products` | name, sku (unique), description, image_feature_path, price (10,2), stock_qte | Pas encore de `category_id` |
| `stock_mouvements` | product_id (FK→products cascade), qte, type, mouvement_date | `type` enum : `in` \| `out` |

### Conventions spécifiques au projet

- Le modèle `User` utilise la syntaxe PHP 8 **attribute** pour les propriétés Eloquent (`#[Fillable([...])]`, `#[Hidden([...])]`) — spécificité de Laravel 13, à reproduire sur les nouveaux modèles.
- Les nouveaux Seeders doivent être enregistrés dans `DatabaseSeeder::run()` via `$this->call([...])`.
- Faker est disponible en dev (`fakerphp/faker`) — l'utiliser pour générer des données réalistes dans les seeders.
