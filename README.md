# GCfy (GC Marketplace)

A campus-exclusive e-commerce platform for Gordon College students - a unified marketplace combining secondhand items, digital products/services from student creators, electronics/parts, and school-partnered vendors. Access is gated by Gordon College school email verification.

## Tech Stack

- **Backend:** PHP with Laravel
- **Frontend:** Laravel Blade + Tailwind CSS + Alpine.js
- **Database:** MySQL
- **Version Control:** Git / GitHub

## Getting Started (Local Setup)

### Prerequisites

| Tool | Version used |
|---|---|
| PHP | 8.4 or newer (8.4.26 tested). Extensions: mbstring, openssl, pdo_mysql, curl, fileinfo, zip |
| Composer | 2.x (2.10.3 tested) |
| Node.js / npm | Node 22 LTS, npm 10 (22.21.0 / 10.9.4 tested) |
| MySQL | 8.x, or MariaDB 10.4+ via XAMPP (10.4.32 tested) |

### Setup Steps

1. Clone the repo and enter the app folder:
   ```
   git clone https://github.com/gcify-marketplace/gcfy.git
   cd gcfy/server
   ```
2. `composer install`
3. `npm install`
4. Copy the environment file: `cp .env.example .env` (PowerShell: `Copy-Item .env.example .env`)
5. `php artisan key:generate`
6. Create the databases (MySQL / phpMyAdmin): `gcfy` for the website, `gcfy_test` for the tests:
   ```sql
   CREATE DATABASE gcfy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE DATABASE gcfy_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   The `.env.example` defaults already match a local root user with no password.
7. `php artisan migrate:fresh --seed` (builds the tables from Jarell's `database/schema/gcfy.sql` and adds the demo data)
8. `npm run dev` (keep it running)
9. In a second terminal: `php artisan serve`, then visit `http://127.0.0.1:8000`

> `.env` is per-person and never committed. Local emails are written to `storage/logs/laravel.log`
> (`MAIL_MAILER=log`), so the verification link is found there.
> Having problems? See [docs/setup.md](docs/setup.md).
> Working on the frontend? Start with [docs/frontend-guide.md](docs/frontend-guide.md).

Registration only accepts `@gordoncollege.edu.ph` addresses.

## Project Structure

```
gcfy/
├── server/                    Laravel app (backend + frontend in one)
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/   Auth (Breeze), Buyer, Seller, Admin
│   │   │   ├── Middleware/
│   │   │   └── Requests/      Auth, Buyer, Seller (form validation)
│   │   ├── Models/
│   │   ├── Policies/
│   │   ├── Services/
│   │   └── View/Components/   Layout components
│   ├── database/              Laravel migrations, factories, seeders
│   ├── resources/
│   │   ├── css/app.css        Tailwind
│   │   ├── js/app.js          Alpine start-up
│   │   ├── js/alpine/         Reusable Alpine.data components
│   │   └── views/             layouts, components (ui, listing, order), partials,
│   │                          auth, profile, catalog, seller, orders, messages, admin
│   ├── routes/                web.php (public), auth.php, buyer.php, seller.php, admin.php
│   └── tests/                 Feature and Unit tests
├── database/                  ERD docs and schema planning (NOT application code)
│   ├── erd/
│   └── schema/
├── docs/                      setup.md, deployment.md, decisions.md
├── .github/                   CI workflow and pull request template
└── README.md
```

Two folders are named `database`. `gcfy/database` holds documents only.
`gcfy/server/database` holds the Laravel migrations and seeders.

## Git Workflow

- Branch names: `feature/<name>`, `fix/<name>`, `chore/<name>`
- Commit style: `feat:`, `fix:`, `docs:`, `chore:`, `ci:` (for example `feat: add listing form`)
- `main` is protected and always deployable. Never commit straight to `main`.
- Open a pull request when ready (the template asks: what changed, how to test, screenshots).
- CI runs the build, code style check (Pint) and tests on every pull request.

Useful commands (from `server/`):

```
php artisan test          # run the tests
vendor/bin/pint           # fix code style
vendor/bin/pint --test    # check style only (what CI runs)
```

## Team Structure

- **Database team:** writes migrations (from the ERD in `gcfy/database`)
- **Backend lead:** writes routes and controllers
- **Frontend team:** writes Blade views, Tailwind styling, Alpine.js interactivity

## Hosting Plan

Railway.app for the app and TiDB Cloud for the production database (subject to change, so all
host details are environment variables). Preparation notes and checklists are in
[docs/deployment.md](docs/deployment.md). Open choices are in [docs/decisions.md](docs/decisions.md).

## Status

In active development - Laravel + Breeze (Blade/Tailwind/Alpine) is set up with the school email
rule, folder structure, route groups and CI. Domain features (listings, orders, messages) come next.

## Frontend handoff status

The mobile-first pass is in place. Desktop behavior is unchanged.

- Frontend views/components are now mobile-first for 320�768px; desktop (lg+) kept otherwise untouched.
- Contact �Help� in the footer is now �Help� and is the only copy change in the frontend pass.
- Data contract and TODO(backend) registry live in [docs/data-contract.md](docs/data-contract.md).
- Component map, role model and other frontend notes live in [docs/frontend-guide.md](docs/frontend-guide.md).
- `php artisan test` stays green (394/394 on the `backend` branch, 2026-11-26).
- Safe-area insets and mobile carousel/scrollbar utilities are in `resources/css/app.css`.
