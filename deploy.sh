#!/usr/bin/env bash
# Deployment script for nasdigital.uk — run from the project root on the server (~/nasdigital)
# Usage: bash deploy.sh
set -e

APP_DIR="$(cd "$(dirname "$0")" && pwd)"
APP_NAME="$(basename "$APP_DIR")"
PUBLIC_HTML="$HOME/public_html"

cd "$APP_DIR"

echo "==> 1/7 Application folder: $APP_DIR"

# --- .env ---------------------------------------------------------------
if [ ! -f .env ]; then
    if [ -f .env.production ]; then
        cp .env.production .env
        echo "==> Copied .env.production -> .env"
        echo "    EDIT IT: nano .env  -> set DB_PASSWORD (and verify DB_DATABASE/DB_USERNAME)"
    else
        echo "!! No .env or .env.production found. Upload one first." >&2
        exit 1
    fi
fi

# --- Composer ------------------------------------------------------------
if [ ! -d vendor ]; then
    echo "==> 2/7 Installing PHP dependencies..."
    composer install --no-dev --optimize-autoloader --no-interaction
else
    echo "==> 2/7 vendor/ present, skipping composer install"
fi

# --- APP_KEY (only if missing) --------------------------------------------
if ! grep -q '^APP_KEY=base64:' .env; then
    echo "==> Generating APP_KEY..."
    php artisan key:generate --force
else
    echo "==> APP_KEY already set, keeping it"
fi

# --- Migrations -----------------------------------------------------------
echo "==> 3/7 Running migrations..."
php artisan migrate --force

# --- Storage --------------------------------------------------------------
echo "==> 4/7 Setting up storage..."
chmod -R 775 storage bootstrap/cache
[ -d "$PUBLIC_HTML" ] && ln -sfn "$APP_DIR/storage/app/public" "$PUBLIC_HTML/storage"
echo "    storage symlink -> $PUBLIC_HTML/storage"

# --- Production caches ----------------------------------------------------
echo "==> 5/7 Building caches..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# --- public_html wiring ---------------------------------------------------
if [ -f "$PUBLIC_HTML/index.php" ]; then
    echo "==> 6/7 Patching public_html/index.php to point at the app..."
    sed -i "s|require __DIR__.'/\.\./bootstrap/app\.php';|require __DIR__.'/../$APP_NAME/bootstrap/app.php';|" "$PUBLIC_HTML/index.php"
    grep -n "bootstrap/app.php" "$PUBLIC_HTML/index.php" || true
else
    echo "!! public_html/index.php not found. Upload the CONTENTS of the app's public/ folder into public_html first." >&2
    exit 1
fi

# --- HTTPS redirect (idempotent) -------------------------------------------
echo "==> 7/7 Ensuring HTTPS redirect in public_html/.htaccess..."
if [ ! -f "$PUBLIC_HTML/.htaccess" ]; then
    echo "RewriteEngine On" > "$PUBLIC_HTML/.htaccess"
fi
grep -q "RewriteCond %{HTTPS} off" "$PUBLIC_HTML/.htaccess" || cat >> "$PUBLIC_HTML/.htaccess" <<'EOF'

# --- Force HTTPS (added by deploy.sh) ---
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</IfModule>
EOF

echo
echo "Deploy complete. Check the site: https://nasdigital.uk"
echo "Remember: upload the built frontend assets (public/build) into $PUBLIC_HTML/build"