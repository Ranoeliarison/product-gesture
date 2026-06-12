# product-gesture

> Exercice technique — 3 heures | Laravel 13.8 / PHP 8.3+

Application de gestion de stock de produits et de clientèle, avec un **panel administrateur** complet et une **API REST** sécurisée.

---

## Contexte

Exercice de 3 heures demandant de concevoir une application Laravel pour :
- Gérer des **produits** et leur **stock**
- Gérer les **clients** (sans gestion des commandes)
- Disposer d'un **panel administrateur** dédié

Le projet va plus loin en ajoutant une **API REST** avec authentification par token (Laravel Sanctum), permettant une future intégration mobile ou tierce.

---

## Fonctionnalités

### Panel Admin (web)
- Tableau de bord récapitulatif
- CRUD **produits** (nom, SKU, prix, stock, image, description)
- CRUD **catégories**
- Suivi des **mouvements de stock** (entrées / sorties avec date)
- Consultation des **clients**

### API REST
- Authentification **Admin** et **Client** par token (Sanctum)
- Endpoints produits, catégories, stock (admin)
- Consultation produits (client)

---

## Stack technique

| Couche | Technologie |
|---|---|
| Backend | Laravel 13.8 / PHP 8.3 |
| Authentification API | Laravel Sanctum 4.3 |
| Frontend | Tailwind CSS 4 + Vite 8 |
| Tests | PHPUnit 12 |
| Logs | Laravel Pail |
| Linting | Laravel Pint |
| Pattern | Repository + Service Layer |

---

## Prérequis

- PHP >= 8.3
- Composer
- Node.js >= 18 + npm
- SQLite (par défaut) ou MySQL/PostgreSQL

---

## Installation

```bash
git clone <url-du-repo>
cd product-app

# Installe tout : dépendances, .env, clé app, migrations, assets
composer run setup
```

## Démarrage

```bash
# Serveur + queue + logs + Vite en parallèle
composer run dev
```

Application disponible sur [http://localhost:8000](http://localhost:8000).

| Interface | URL |
|---|---|
| Panel Admin | `/admin/dashboard` |
| Espace Client | `/client/dashboard` |
| API | `/api/...` |

---

## Schéma de base de données

| Table | Colonnes clés | Notes |
|---|---|---|
| `users` | name, firstname, email, adress, phone, type, password | `type` : `admin` \| `client` |
| `categories` | name | — |
| `products` | name, sku (unique), description, image_feature_path, price, stock_qte | — |
| `stock_mouvements` | product_id, qte, type, mouvement_date | `type` : `in` \| `out` |
| `personal_access_tokens` | — | Géré par Sanctum |

---

## API REST

Base URL : `/api`

### Publique

| Méthode | Endpoint | Description |
|---|---|---|
| `POST` | `/api/auth/login` | Connexion (admin ou client) |
| `POST` | `/api/auth/register` | Inscription client |

### Protégée (Bearer token)

| Méthode | Endpoint | Rôle |
|---|---|---|
| `GET` | `/api/auth/me` | Tous |
| `POST` | `/api/auth/logout` | Tous |
| `GET/POST` | `/api/admin/products` | Admin |
| `GET/PUT/DELETE` | `/api/admin/products/{id}` | Admin |
| `GET/POST` | `/api/admin/categories` | Admin |
| `GET/PUT/DELETE` | `/api/admin/categories/{id}` | Admin |
| `GET/POST` | `/api/admin/stock` | Admin |
| `GET` | `/api/client/products` | Client |
| `GET` | `/api/client/products/{id}` | Client |

### Exemple

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email": "admin@example.com", "password": "password"}'
```

```json
{
  "token": "1|abc123...",
  "user": { "id": 1, "name": "Admin", "type": "admin" }
}
```

---

## Architecture

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Panel web admin
│   │   ├── Client/         # Espace web client
│   │   ├── Auth/           # Authentification web
│   │   └── Api/            # API REST
│   ├── Middleware/         # Guards admin/client
│   ├── Requests/           # Validation (Form Requests)
│   └── Resources/          # Transformation JSON (API Resources)
├── Models/                 # Eloquent — syntaxe PHP 8 attributes
├── Repositories/
│   ├── Contracts/          # Interfaces
│   └── Eloquent/           # Implémentations
└── Services/               # Logique métier découplée
```

---

## Commandes utiles

```bash
# Tests
composer run test
php artisan test --filter NomDuTest

# Linting
./vendor/bin/pint              # corrige automatiquement
./vendor/bin/pint --test       # vérifie sans modifier

# Base de données
php artisan migrate
php artisan migrate:fresh --seed
php artisan db:seed

# Assets
npm run dev     # watch
npm run build   # production
```

---

## Roadmap — Intégration frontend SPA

L'API REST est prête. La prochaine étape naturelle est de construire un frontend découplé (SPA) qui la consomme.

### Choix du framework

| Critère | Vue.js 3 | React 19 |
|---|---|---|
| Courbe d'apprentissage | Douce (Options API ou Composition API) | Modérée (JSX, hooks) |
| Intégration Laravel | Inertia.js officiel, `laravel-vite-plugin` natif | Idem via Inertia ou Vite standalone |
| Typage | TypeScript supporté | TypeScript natif (meilleur DX) |
| Écosystème | Pinia (state), Vue Router | Redux / Zustand / TanStack Query |
| Recommandé pour ce projet | ✅ Vue 3 + Inertia (moins de config) | ✅ React si équipe JS déjà formée |

### Architecture cible (mode SPA découplée)

```
frontend/               # projet Vite indépendant (ou dans resources/js)
├── src/
│   ├── api/            # clients axios par domaine (auth, products, stock…)
│   ├── components/     # composants réutilisables (Table, Modal, Badge…)
│   ├── pages/          # vues liées aux routes
│   │   ├── auth/       # Login, Register
│   │   ├── admin/      # Dashboard, Products, Categories, Stock
│   │   └── client/     # Catalogue produits
│   ├── stores/         # Pinia (Vue) ou Zustand (React) — auth, panier…
│   └── router/         # Vue Router ou React Router
```

### Plan d'implémentation suggéré

1. **Authentification** — formulaires Login / Register → appel `/api/auth/*` → stockage token (`localStorage` ou cookie httpOnly)
2. **Guard de routes** — redirection si non authentifié, séparation admin / client
3. **Tableau de bord admin** — stats récapitulatives (produits, stock bas, derniers mouvements)
4. **CRUD Produits** — liste paginée, création/édition avec upload image, suppression
5. **CRUD Catégories** — simple table + modale
6. **Mouvements de stock** — formulaire entrée/sortie, historique filtrable
7. **Espace client** — catalogue produits avec recherche et filtre par catégorie

### Démarrage rapide (Vue 3 + Vite standalone)

```bash
npm create vue@latest frontend -- --typescript --router --pinia
cd frontend
npm install axios
# configurer vite.config.ts pour proxy /api → http://localhost:8000
```

```ts
// src/api/client.ts
import axios from 'axios'

export const http = axios.create({ baseURL: '/api' })

http.interceptors.request.use(cfg => {
  const token = localStorage.getItem('token')
  if (token) cfg.headers.Authorization = `Bearer ${token}`
  return cfg
})
```

### Démarrage rapide (React + Vite standalone)

```bash
npm create vite@latest frontend -- --template react-ts
cd frontend
npm install axios react-router-dom
```

```ts
// src/api/client.ts
import axios from 'axios'

export const http = axios.create({ baseURL: '/api' })

http.interceptors.request.use(cfg => {
  const token = localStorage.getItem('token')
  if (token) cfg.headers!.Authorization = `Bearer ${token}`
  return cfg
})
```

---

## Licence

MIT
