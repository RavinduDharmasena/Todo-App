#!/usr/bin/env sh
set -e

# Optional: install PHP deps if vendor/ is missing (dev-friendly)
if [ ! -f vendor/autoload.php ]; then
  echo "Installing composer dependencies..."
  composer install --no-interaction --prefer-dist
fi

# Ensure APP_KEY exists (useful in fresh containers)
if [ -z "$(php -r "echo env('APP_KEY');")" ]; then
  echo "Generating APP_KEY..."
  php artisan key:generate --force || true
fi

# Wait for DB (uses DB_HOST/DB_PORT or defaults to db:3306)
DB_HOST="${DB_HOST:-db}"
DB_PORT="${DB_PORT:-3306}"

echo "Waiting for MySQL at ${DB_HOST}:${DB_PORT} ..."
until nc -z "${DB_HOST}" "${DB_PORT}"; do
  sleep 1
done

echo "Running migrations + seed..."
# --force allows it to run even if APP_ENV=production
php artisan migrate --force --seed

echo "Starting PHP-FPM..."
exec php-fpm -F
