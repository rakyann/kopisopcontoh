#!/bin/bash
# Vercel build script: runs before deployment
set -e

echo "▶ Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

echo "▶ Copying .env from example..."
cp .env.example .env
php artisan key:generate

echo "▶ Setting up SQLite database with seeded data..."
touch database/database.sqlite
php artisan migrate --seed --force

echo "▶ Caching config, routes, views..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "▶ Building Vite assets..."
npm ci
npm run build

echo "✓ Build complete!"
