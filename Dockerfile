# Stage 1: Build frontend assets
FROM node:22-alpine AS frontend

WORKDIR /app

COPY src/laravel-app/ .

RUN npm install
RUN npm run build


# Stage 2: Install PHP dependencies
FROM composer:2 AS vendor

WORKDIR /app

COPY src/laravel-app/ .

RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader


# Stage 3: Laravel runtime
FROM php:8.3-cli AS runtime

RUN apt-get update && apt-get install -y \
    libonig-dev \
    libsqlite3-dev \
    libxml2-dev \
    libcurl4-openssl-dev \
    && docker-php-ext-install \
    pdo_sqlite \
    mbstring \
    bcmath \
    pcntl \
    dom \
    xml \
    curl \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

COPY src/laravel-app/ .
COPY --from=vendor /app/vendor ./vendor
COPY --from=frontend /app/public/build ./public/build

RUN mkdir -p storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

RUN php artisan package:discover --ansi

EXPOSE 8000


CMD ["sh", "-c", "mkdir -p /data && touch /data/database.sqlite && if [ ! -f .env ]; then cp .env.example .env; fi && sed -i 's/^SESSION_DRIVER=.*/SESSION_DRIVER=file/' .env && if grep -q '^DB_DATABASE=' .env; then sed -i 's|^DB_DATABASE=.*|DB_DATABASE=/data/database.sqlite|' .env; else echo 'DB_DATABASE=/data/database.sqlite' >> .env; fi && if ! grep -q '^APP_KEY=base64:' .env; then php artisan key:generate --force; fi && php artisan migrate --force && exec php artisan serve --host=0.0.0.0 --port=8000"]

