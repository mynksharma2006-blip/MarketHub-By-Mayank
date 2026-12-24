#!/bin/sh
set -e

PORT="${PORT:-8080}"
export APP_ENV="${APP_ENV:-production}"
export APP_DEBUG="${APP_DEBUG:-false}"
export DB_CONNECTION="${DB_CONNECTION:-sqlite}"
export DB_DATABASE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"

sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/\\*:8080/\\*:${PORT}/g" /etc/apache2/sites-available/000-default.conf

mkdir -p /var/www/html/database
touch "$DB_DATABASE"

if [ -z "$APP_KEY" ]; then
    KEY_FILE="/var/www/html/database/.app_key"
    if [ -f "$KEY_FILE" ]; then
        export APP_KEY="$(cat "$KEY_FILE")"
    else
        export APP_KEY="$(php artisan key:generate --show --no-ansi)"
        printf '%s' "$APP_KEY" > "$KEY_FILE"
        chmod 600 "$KEY_FILE"
    fi
fi

php artisan config:clear
php artisan migrate --force --seed
php artisan storage:link 2>/dev/null || true
php artisan config:cache
php artisan route:cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/public/storage /var/www/html/database

exec "$@"
