#!/bin/sh

set -eu

composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
php artisan migrate --force
php artisan view:clear
php artisan config:clear
php artisan route:clear
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# The Laravel application and the public document root are both deployed to
# DEPLOY_PATH (Hostinger's public_html).  Copy Vite's generated files from the
# Laravel public directory into the document root served by the domain.
WEB_ROOT="$(pwd)"

test -f "$WEB_ROOT/index.php"
test -f public/build/manifest.json

echo "Copying compiled public assets to $WEB_ROOT/build..."
mkdir -p "$WEB_ROOT/build"
cp -Rpf public/build/. "$WEB_ROOT/build/"
cp -f public/.htaccess public/robots.txt public/favicon.ico "$WEB_ROOT/" 2>/dev/null || true

# Do not report a successful deploy if Vite files were not actually copied to
# the live web root.
test -f "$WEB_ROOT/build/manifest.json"
grep -o 'assets/[^"[:space:]]*' "$WEB_ROOT/build/manifest.json" | sort -u | while IFS= read -r asset; do
    test -f "$WEB_ROOT/build/$asset"
done

echo "Public assets copied successfully!"
