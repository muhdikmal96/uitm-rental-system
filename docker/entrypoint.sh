#!/usr/bin/env sh
set -e

PORT="${PORT:-7860}"
export PORT

# Render Nginx config with runtime PORT
sed "s/\${PORT}/${PORT}/g" /etc/nginx/templates/default.conf.template > /etc/nginx/conf.d/default.conf

# Ensure Laravel writable directories and storage symlink
mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs
chown -R www-data:www-data storage bootstrap/cache
php artisan storage:link --force || true

# Run database migrations if enabled
if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force || true
fi

# Cache config, routes, and views for production
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Start lightweight background queue worker if database queue is enabled
if [ "${QUEUE_CONNECTION:-sync}" = "database" ]; then
    (
        while true; do
            php artisan queue:work database --sleep=3 --tries=3 --max-time=3600 --memory=128 || true
            sleep 2
        done
    ) &
fi

# Start PHP-FPM in background and Nginx in foreground
php-fpm -D
exec nginx -g "daemon off;"
