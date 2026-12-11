# music-app

Application musicale réalisée en Laravel + Vue (Inertia) 

## Fonctionnalités

- **Accueil (`/`)** : liste des sons avec pochette, recherche par titre ou artiste, lecture en un clic.
- **Inscription / connexion** : boutons visibles directement sur l'accueil.
- **Playlists (`/playlists`)** : chaque utilisateur crée, modifie et supprime ses propres playlists.
- **Administration des sons** : un admin peut ajouter, modifier et supprimer des sons.
- **Clés API (`/api-keys`)** : chaque utilisateur gère ses clés et appelle `GET /api/playlists` avec le header `x-api-key`.

## Stack technique

| Côté | Outils |
| --- | --- |
| Back-end | Laravel 13, PHP 8.4, Jetstream (Fortify, Sanctum), SQLite |
| Front-end | Vue 3, Inertia.js, Tailwind CSS, Vite |
| Tests | Pest |

## Prérequis

- **PHP 8.4** avec les extensions `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`
- **Composer**
- **Node.js** (LTS) et npm
- **Git**
- **Une connexion internet** pour les pochettes et les extraits audio

## Installation

```powershell
git clone https://github.com/jesselazare/music-app-api.git
cd music-app-api
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
composer run dev
```

L'application est ensuite disponible sur **http://localhost:8000**.