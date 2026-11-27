# GC Marketplace (GCfy) production image for Railway (or any Docker host).
# Built from the repository root because the app (server/) reads the schema from database/schema/gcfy.sql.

# 1) PHP dependencies (dev packages included: the demo seeders use Faker)
FROM composer:2 AS vendor
WORKDIR /app/server
COPY server/composer.json server/composer.lock ./
RUN composer install --no-scripts --no-autoloader --prefer-dist --no-interaction --ignore-platform-reqs

# 2) Front-end assets (Vite + Tailwind; Tailwind scans some vendor views, so vendor is copied in)
FROM node:22-alpine AS assets
WORKDIR /app/server
COPY server/package.json server/package-lock.json ./
RUN npm ci
COPY server/ ./
COPY --from=vendor /app/server/vendor ./vendor
RUN npm run build

# 3) Runtime: FrankenPHP (Caddy + PHP 8.4) serves server/public
FROM dunglas/frankenphp:1-php8.4
RUN install-php-extensions pdo_mysql mysqli intl zip gd bcmath exif pcntl opcache \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf 'upload_max_filesize=8M\npost_max_size=16M\nmemory_limit=256M\nexpose_php=Off\n' > "$PHP_INI_DIR/conf.d/gcfy.ini"
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY database/ ./database/
COPY server/ ./server/
COPY --from=vendor /app/server/vendor ./server/vendor
COPY --from=assets /app/server/public/build ./server/public/build

WORKDIR /app/server
RUN composer dump-autoload --optimize --no-interaction \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs storage/app/public bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache \
    && chmod +x docker/start.sh

ENV APP_ENV=production
CMD ["sh", "docker/start.sh"]
