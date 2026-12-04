#!/bin/bash
set -e

cd /var/www/html

export COMPOSER_ALLOW_SUPERUSER=1

echo "Installing Composer dependencies..."
composer install --no-interaction --optimize-autoloader

chmod +x vendor/bin/* 2>/dev/null || true

echo "Running database migrations..."
composer migrate

chown -R www-data:www-data /var/www/html

exec "$@"
