#!/usr/bin/env bash
set -euo pipefail

if [ -z "${APP_KEY:-}" ] || [ "$APP_KEY" = "" ]; then
  php artisan key:generate --force || true
fi

if [ -n "${DB_HOST:-}" ]; then
  echo "Waiting for MySQL at ${DB_HOST}:${DB_PORT:-3306}..."
  until php -r '
    $h=getenv("DB_HOST"); $p=getenv("DB_PORT")?:3306; $u=getenv("DB_USERNAME"); $pw=getenv("DB_PASSWORD");
    $db=getenv("DB_DATABASE"); try { new PDO("mysql:host=$h;port=$p;dbname=$db",$u,$pw); $ok=true; } catch(Exception $e){ $ok=false; }
    if(!$ok) { exit(1);}'; do
    sleep 1
  done
  echo "MySQL is ready."
fi

php artisan migrate --force || true

echo "Starting Laravel server on 0.0.0.0:8000"
php -S 0.0.0.0:8000 -t public public/index.php
