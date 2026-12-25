#!/bin/sh
set -e

cd /var/www/html

# Pastikan izin direktori storage & bootstrap/cache selalu writable oleh www-data
mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Buat symlink public/storage jika belum ada
if [ ! -L public/storage ]; then
    php artisan storage:link --force || true
fi

# Generate APP_KEY sementara jika kosong di environment local (untuk production wajib diset via .env)
if [ -z "$APP_KEY" ] && [ "$APP_ENV" = "local" ]; then
    echo "INFO: APP_KEY kosong — harap jalankan 'php artisan key:generate' atau isi APP_KEY di file .env."
fi

# Jalankan migration otomatis hanya jika diaktifkan (default aktif di service app, nonaktif di scheduler)
if [ "$RUN_MIGRATIONS" = "true" ]; then
    echo "Menjalankan database migration..."
    php artisan migrate --force
fi

# Jalankan seeder jika diminta secara eksplisit
if [ "$RUN_SEEDERS" = "true" ]; then
    echo "Menjalankan database seeder..."
    php artisan db:seed --force
fi

# Cache konfigurasi, route, dan view saat berjalan di mode production
if [ "$APP_ENV" = "production" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

exec "$@"
