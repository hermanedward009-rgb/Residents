#!/bin/sh
set -e

if [ -n "$DATABASE_URL" ]; then
  export DB_CONNECTION="${DB_CONNECTION:-pgsql}"
  export DB_URL="$DATABASE_URL"
fi

mkdir -p storage/framework/{sessions,views,cache/data}

php artisan migrate --force --seed
php artisan portal:ensure-admin
php artisan storage:link 2>/dev/null || true
php artisan config:cache
php artisan route:cache

exec apache2-foreground