#!/bin/sh
set -e

if [ -n "$DATABASE_URL" ]; then
  export DB_CONNECTION="${DB_CONNECTION:-pgsql}"
  export DB_URL="${DB_URL:-$DATABASE_URL}"
fi

# Prefer Render's public HTTPS URL so asset()/route() never emit http:// links.
if [ -n "$RENDER_EXTERNAL_URL" ]; then
  export APP_URL="$RENDER_EXTERNAL_URL"
  export ASSET_URL="${ASSET_URL:-$RENDER_EXTERNAL_URL}"
fi
export SESSION_SECURE_COOKIE="${SESSION_SECURE_COOKIE:-true}"

# Render generateValue APP_KEY is not Laravel-compatible (wrong length).
# Ensure a valid 32-byte base64 key before bootstrapping the app.
APP_KEY_OK=$(php -r '
$key = getenv("APP_KEY") ?: "";
$raw = str_starts_with($key, "base64:") ? base64_decode(substr($key, 7), true) : $key;
echo (is_string($raw) && (strlen($raw) === 16 || strlen($raw) === 32)) ? "1" : "0";
' 2>/dev/null || echo 0)
if [ "$APP_KEY_OK" != "1" ]; then
  export APP_KEY="$(php -r 'echo "base64:".base64_encode(random_bytes(32));')"
  echo "Generated a valid APP_KEY for this instance (previous key was invalid)."
fi

mkdir -p \
  storage/framework/sessions \
  storage/framework/views \
  storage/framework/cache/data \
  storage/logs \
  storage/app/public \
  bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

php artisan migrate --force
php artisan portal:import-avatars 2>/dev/null || true
php artisan portal:import-receipts 2>/dev/null || true
php artisan portal:ensure-admin
php artisan storage:link 2>/dev/null || true
php artisan view:clear 2>/dev/null || true
php artisan config:clear 2>/dev/null || true

# Ensure dirs still exist/writable after artisan commands
mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

PORT="${PORT:-80}"
if [ -f /etc/apache2/ports.conf ]; then
  sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
fi
if [ -f /etc/apache2/sites-available/000-default.conf ]; then
  sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
fi

exec apache2-foreground
