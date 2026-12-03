#!/bin/sh

set -eu

composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
php artisan view:clear
php artisan migrate --force
php artisan db:seed --class=CompanySizeSeeder --force
php artisan config:clear
php artisan route:clear
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# The Laravel application is deployed to /home/<account>/app/jobportal while
# osyskimat.com is served from /home/<account>/domains/osyskimat.com/public_html.
# Resolve the web root relative to the application directory so deployment does
# not silently skip the live asset copy.
APP_ROOT="$(pwd)"
if [ -d "$APP_ROOT/../../domains/osyskimat.com/public_html" ]; then
    WEB_ROOT="$APP_ROOT/../../domains/osyskimat.com/public_html"
elif [ -f "$APP_ROOT/index.php" ]; then
    # Fallback for installations where the application itself is public_html.
    WEB_ROOT="$APP_ROOT"
else
    echo "Could not locate the osyskimat.com web root." >&2
    exit 1
fi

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
