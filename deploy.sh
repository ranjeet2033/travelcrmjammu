#!/usr/bin/env bash
set -e

echo "Installing PHP production dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

if [ ! -f .env ]; then
  echo "Creating .env from .env.production.example (update DB and APP_URL after this)..."
  cp .env.production.example .env
  php artisan key:generate --force
fi

echo "Running database migrations..."
php artisan migrate --force

echo "Linking public storage..."
php artisan storage:link || true

echo "Clearing and warming caches..."
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Setting writable permissions..."
chmod -R 775 storage bootstrap/cache

echo "Deployment complete!"
