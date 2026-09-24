# GCfy (GC Marketplace)

A campus-exclusive e-commerce platform for Gordon College students - a unified marketplace combining secondhand items, digital products/services from student creators, electronics/parts, and school-partnered vendors. Access is gated by Gordon College school email verification.

## Tech Stack

- **Backend:** PHP with Laravel
- **Frontend:** Laravel Blade + Tailwind CSS + Alpine.js
- **Database:** MySQL
- **Version Control:** Git / GitHub

## Project Structure

gcfy/
├── server/ # Laravel application (backend + frontend, unified)
│ ├── app/ # Controllers, models, business logic
│ ├── database/ # Migrations, seeders
│ ├── resources/
│ │ ├── views/ # Blade templates
│ │ ├── css/ # Tailwind source
│ │ └── js/ # Alpine.js and other JS
│ └── routes/ # Web routes
├── database/ # ERD docs and schema planning (not application code)
└── README.md


## Getting Started (Local Setup)

### Prerequisites
- PHP 8.1+
- Composer
- Node.js + npm
- MySQL (XAMPP recommended for local dev)

### Setup Steps

1. Clone the repo:

git clone https://github.com/gcify-marketplace/gcfy.git
cd gcfy/server


2. Install PHP dependencies:

composer install


3. Install JS dependencies and build frontend assets:

npm install
npm run dev


4. Copy the environment file and generate an app key:

cp .env.example .env
php artisan key:generate


5. Set up your local MySQL database (via XAMPP/phpMyAdmin), then update `.env`:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gcfy
DB_USERNAME=root
DB_PASSWORD=


6. Run migrations:

php artisan migrate


7. Start the dev server:

php artisan serve

   Visit `http://127.0.0.1:8000`

> Note: `.env` is per-person and never committed - each individual configures the own local database credentials.

## Branching Strategy

main → protected, always deployable
└── dev → shared integration branch
└── feature/<name>-<task> → individual work


- Branch off `dev` for any new work: `feature/<yourname>-<task>`
- Open a pull request into `dev` when ready, not into `main`
- `dev` gets merged into `main` periodically once stable
- Keep feature branches small and short-lived to avoid merge conflicts

## Team Structure

- **Frontend:** Blade templates, Tailwind styling, Alpine.js interactivity
- **Backend:** Laravel controllers, routes, business logic
- **Database:** Schema design, migrations, ERD

## Status

In active development - base Laravel + Breeze (Blade/Tailwind/Alpine) scaffolding is set up. Feature development in progress.
