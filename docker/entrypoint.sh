#!/bin/sh
set -e
cd /var/www/html

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs
php artisan storage:link --force || true

if [ "$RUN_MIGRATIONS" = "true" ]; then
    php artisan migrate --force
fi

php artisan optimize
php artisan filament:optimize || true

chown -R www-data:www-data storage bootstrap/cache
exec "$@"
