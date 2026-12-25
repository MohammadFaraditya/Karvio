# ==============================================================================
# Stage 1: Build frontend assets (Tailwind CSS + Vite + Alpine.js)
# ==============================================================================
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package.json package-lock.json ./
# Pakai npm install agar tidak gagal jika package-lock.json kurang sinkron (misal beda transitive dep di Windows vs Alpine)
RUN npm install --no-audit --no-fund

COPY resources ./resources
COPY public ./public
COPY vite.config.js postcss.config.js tailwind.config.js ./

RUN npm run build

# ==============================================================================
# Stage 2: Install PHP dependencies (Composer)
# ==============================================================================
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./
# ext-zip & ext-gd terpasang pada stage runtime (app), jadi skip platform check di stage builder ini
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts \
    --ignore-platform-req=ext-zip \
    --ignore-platform-req=ext-gd

# ==============================================================================
# Stage 3: PHP-FPM Runtime (Karvio App & Scheduler)
# ==============================================================================
FROM php:8.3-fpm-alpine AS app

# Set timezone ke Asia/Jakarta sesuai konfigurasi aplikasi
ENV TZ=Asia/Jakarta

# Install library sistem & ekstensi PHP yang dibutuhkan Laravel, MySQL, DomPDF, dan FastExcel
RUN apk add --no-cache \
        tzdata \
        bash \
        curl \
        icu-dev \
        libzip-dev \
        libpng-dev \
        libjpeg-turbo-dev \
        libwebp-dev \
        freetype-dev \
        oniguruma-dev \
        zip \
        unzip \
    && cp /usr/share/zoneinfo/Asia/Jakarta /etc/localtime \
    && echo "Asia/Jakarta" > /etc/timezone \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        bcmath \
        exif \
        intl \
        pcntl \
        zip \
        gd \
        opcache \
    && rm -rf /var/cache/apk/*

# Konfigurasi PHP custom (timezone, batas upload, memory limit)
COPY docker/php/custom.ini /usr/local/etc/php/conf.d/99-karvio.ini

WORKDIR /var/www/html

# Salin source code aplikasi, vendor, dan hasil build Vite
COPY . .
COPY --from=vendor /app/vendor ./vendor
COPY --from=frontend /app/public/build ./public/build

# Siapkan direktori writable Laravel dan jalankan package discovery
RUN mkdir -p \
        storage/app/public \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && php artisan package:discover --ansi || true \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Salin entrypoint script (normalisasi CRLF agar aman jika diedit dari Windows)
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]

# ==============================================================================
# Stage 4: Nginx Web Server (menyajikan static asset + proxy PHP-FPM)
# ==============================================================================
FROM nginx:1.27-alpine AS web

ENV TZ=Asia/Jakarta

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=app /var/www/html/public /var/www/html/public

EXPOSE 80
