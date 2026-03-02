# Volleybal Toernooi Planner

A web application for organizing volleyball tournaments — from registration and pool creation to scheduling, scoring, and finals.

## Tech Stack

- **Backend:** Laravel 12, PHP 8.4
- **Admin Panel:** Filament 5 (`/beheer`)
- **Frontend:** Livewire 4, Flux UI, Tailwind CSS 4
- **Auth:** Laravel Fortify (with 2FA)
- **Database:** SQLite
- **Testing:** Pest 4
- **Code Style:** Laravel Pint

## Features

- Tournament CRUD with status workflow (Draft, Registration Open, Pools Created, Schedule Set, In Progress, Completed)
- Configurable tournament levels (e.g. Recreant / Competition)
- Team registration with contact info and members
- Court management per tournament
- Automatic pool generation with snake-draft team distribution
- Round-robin match generation per pool
- Schedule generation with back-to-back prevention and court assignment
- Score entry via unique match links (QR-ready)
- Standings calculation and knockout bracket (planned)
- Dutch and English translations

## Requirements

- PHP 8.2+
- Composer
- Node.js & npm

## Installation

```bash
git clone <repository-url>
cd ligthart
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
```

## Development

```bash
composer run dev
```

This starts the Laravel dev server, queue worker, log tail, and Vite dev server concurrently.

## Testing

```bash
php artisan test
```

## Code Style

```bash
vendor/bin/pint
```

## License

MIT
