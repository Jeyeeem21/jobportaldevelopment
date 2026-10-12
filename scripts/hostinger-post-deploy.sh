#!/bin/sh

set -eu

composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
php artisan migrate --force
php artisan db:seed --force
php artisan view:clear
php artisan config:clear
php artisan route:clear
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Copy public assets to web root (for shared hosting setup)
if [ -d "../domains/osyskimat.com/public_html" ]; then
    echo "Copying public assets to web root..."
    cp -rf public/build ../domains/osyskimat.com/public_html/
    cp -f public/.htaccess public/robots.txt public/favicon.ico ../domains/osyskimat.com/public_html/ 2>/dev/null || true
    echo "Public assets copied successfully!"
fi
