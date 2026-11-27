#!/usr/bin/env bash
# Railway / Nixpacks post-build script
set -e

echo "▶ Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "▶ Setting up .env..."
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate
fi

echo "▶ Setting up database..."
touch database/database.sqlite
php artisan migrate --seed --force

echo "▶ Caching config, routes, views..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "▶ Building Vite assets..."
npm ci --prefer-offline
npm run build

echo "✓ Build complete!"
