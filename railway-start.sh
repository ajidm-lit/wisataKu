#!/bin/sh
set -e

php artisan migrate --force

if [ -n "$ADMIN_EMAIL" ] && [ -n "$ADMIN_PASSWORD" ]; then
    php artisan wisataku:admin "$ADMIN_EMAIL" "$ADMIN_PASSWORD" "${ADMIN_NAME:-Admin}"
fi

php artisan storage:link --force
php artisan config:cache

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
