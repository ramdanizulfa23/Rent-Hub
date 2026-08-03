#!/bin/bash

# Railway/Render startup script
echo "=== Running deployment setup ==="

# Generate APP_KEY if not set
if [ -z "$APP_KEY" ]; then
    echo "Generating APP_KEY..."
    php artisan key:generate --force
fi

# Clear all caches before build
echo "Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Run migrations
echo "Running migrations..."
php artisan migrate --force

# Cache configs for performance
echo "Caching configurations..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Link storage
echo "Linking storage..."
php artisan storage:link

echo "=== Setup complete, starting server ==="

# Start the server
exec php artisan serve --host=0.0.0.0 --port=${PORT:-8080}