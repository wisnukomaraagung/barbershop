# ============================================================
# Stage 1: Build frontend assets (Tailwind + Vite)
# ============================================================
FROM node:22-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json .npmrc ./
RUN npm ci

COPY vite.config.js tailwind.config.js postcss.config.js ./
COPY resources ./resources
COPY public ./public

RUN npm run build

# ============================================================
# Stage 2: Laravel application runtime
# ============================================================
FROM php:8.4-cli

# System dependencies + PHP extensions required by dompdf, maatwebsite/excel, pgsql
RUN apt-get update && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libicu-dev \
        libonig-dev \
        libpq-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" gd zip intl bcmath pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install PHP dependencies first for better layer caching
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

# Application source
COPY . .

# Frontend assets built in stage 1
COPY --from=assets /app/public/build ./public/build

# Build package manifest and ensure writable framework directories
RUN php artisan package:discover --ansi \
    && mkdir -p storage/framework/sessions storage/framework/cache/data storage/framework/views bootstrap/cache \
    && chmod -R ugo+rwX storage bootstrap/cache

EXPOSE 10000

# Render provides the port via $PORT. Migrations and seeding run on boot;
# the seeder requires ADMIN_PASSWORD (and friends) in production.
CMD ["sh", "-c", "php artisan migrate --force && php artisan db:seed --force && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}"]
