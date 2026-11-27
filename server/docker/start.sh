#!/bin/sh
# Container start (Railway): cache config, build the database on the first boot, then serve.
set -e

# Railway's MySQL plugin gives MYSQL* variables; map them when DB_* are not set explicitly.
export DB_HOST="${DB_HOST:-$MYSQLHOST}"
export DB_PORT="${DB_PORT:-$MYSQLPORT}"
export DB_DATABASE="${DB_DATABASE:-$MYSQLDATABASE}"
export DB_USERNAME="${DB_USERNAME:-$MYSQLUSER}"
export DB_PASSWORD="${DB_PASSWORD:-$MYSQLPASSWORD}"

php artisan config:cache
php artisan view:cache

# First boot: runs gcfy.sql (40 tables) through the migration; later boots: nothing new to migrate.
php artisan migrate --force
# Demo data only when the database is empty (never duplicates or overwrites real data).
php artisan gcfy:seed-if-empty

# Uploaded photos: storage/app/public (mount a volume there) served through public/storage.
mkdir -p storage/app/public
php artisan storage:link --force || true

exec frankenphp php-server --root public/ --listen ":${PORT:-8080}"
