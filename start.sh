#!/bin/sh

# Create .env if missing
if [ ! -f .env ]; then
  cp .env.example .env
fi

# Ensure SQLite exists
mkdir -p database
touch database/database.sqlite

# Generate app key only if missing
php artisan key:generate --force

# Run migrations and seeders
php artisan migrate --seed --force

# Create storage link
php artisan storage:link || true

# Clear caches
php artisan config:clear
php artisan cache:clear

# Start Laravel
php artisan serve --host=0.0.0.0 --port=10000