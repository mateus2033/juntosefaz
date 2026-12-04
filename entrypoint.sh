#!/bin/bash
set -e

cd /var/www/html

if [ ! -d "vendor" ] || [ ! -f "vendor/autoload.php" ]; then
    echo "Installing Composer dependencies..."
    composer install --no-interaction --optimize-autoloader
fi

if [ -d "vendor/bin" ]; then
    chmod +x vendor/bin/* 2>/dev/null || true
fi

chown -R www-data:www-data /var/www/html

exec "$@"
