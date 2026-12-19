#!/bin/bash
# Run by cPanel Git (.cpanel.yml) after "Deploy HEAD Commit". Builds nothing: assets in public/build are committed.
set -e

APP_DIR="$(cd "$(dirname "$0")/.." && pwd)"
PHP_DIR=/opt/cpanel/ea-php83/root/usr/bin
PHP="$PHP_DIR/php"
cd "$APP_DIR"

if [ ! -f .env ]; then
    echo "ERROR: falta $APP_DIR/.env (ver DEPLOY.md). No se desplegó." >&2
    exit 1
fi

mkdir -p storage/app/private storage/app/public storage/framework/cache/data storage/framework/sessions \
         storage/framework/views storage/logs bootstrap/cache public/uploads
chmod -R 775 storage bootstrap/cache public/uploads

# Put PHP 8.3 first so composer (and its @php scripts) never run on the server's default PHP.
export PATH="$PHP_DIR:$PATH"

# Composer is not always on PATH in cPanel shells: try the usual locations, else install a local copy.
COMPOSER_BIN=""
for candidate in "$(command -v composer 2>/dev/null)" /opt/cpanel/composer/bin/composer /usr/local/bin/composer "$HOME/bin/composer.phar"; do
    if [ -n "$candidate" ] && [ -f "$candidate" ]; then
        COMPOSER_BIN="$candidate"
        break
    fi
done

if [ -z "$COMPOSER_BIN" ]; then
    echo "Composer no encontrado: instalando en $HOME/bin/composer.phar"
    mkdir -p "$HOME/bin"
    "$PHP" -r "copy('https://getcomposer.org/installer', '$HOME/bin/composer-setup.php');"
    "$PHP" "$HOME/bin/composer-setup.php" --install-dir="$HOME/bin" --filename=composer.phar --quiet
    rm -f "$HOME/bin/composer-setup.php"
    COMPOSER_BIN="$HOME/bin/composer.phar"
fi

# A phar (shebang mentions php) runs under PHP 8.3 explicitly; a shell wrapper runs as-is (PATH already prefers 8.3).
if head -n 1 "$COMPOSER_BIN" | grep -q php; then
    "$PHP" "$COMPOSER_BIN" install --no-dev --optimize-autoloader --no-interaction --no-progress
else
    "$COMPOSER_BIN" install --no-dev --optimize-autoloader --no-interaction --no-progress
fi

"$PHP" artisan down --retry=15 || true
trap '"$PHP" artisan up' EXIT

"$PHP" artisan migrate --force
"$PHP" artisan optimize:clear
"$PHP" artisan optimize
"$PHP" artisan filament:optimize

echo "Deploy OK: $(git rev-parse --short HEAD 2>/dev/null || echo sin-git)"
