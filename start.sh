#!/bin/bash
set -e

# Generate APP_KEY if not set
if [ -z "$APP_KEY" ] || [ "$APP_KEY" = "base64:" ]; then
    php artisan key:generate --force
fi

# Create .env if not exists
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Ensure APP_URL is set
if grep -q "^APP_URL=$" .env; then
    APP_URL="http://${PORT:-80}" sed -i "s|^APP_URL=|APP_URL=https://$APP_URL|" .env
fi

# Clear caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Run migrations
php artisan migrate --force

# Cache configs for performance
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Link storage
php artisan storage:link

# Start server
exec php artisan serve --host=0.0.0.0 --port=${PORT:-8080}