#!/bin/sh
set -eu

cd /var/www/html

if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

if [ ! -f vendor/autoload.php ]; then
    composer install --no-interaction --prefer-dist
fi

echo "Waiting for database..."
attempt=0
until php -r '
    require "/var/www/html/bootstrap/app.php";
    Lib\Database::connection();
' >/dev/null 2>&1; do
    attempt=$((attempt + 1))
    if [ "$attempt" -ge 30 ]; then
        echo "Database is not reachable."
        exit 1
    fi
    sleep 2
done

php database/migrate.php
exec apache2-foreground
