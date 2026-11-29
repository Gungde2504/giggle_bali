#!/bin/sh
set -e

if [ ! -f vendor/autoload.php ]; then
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

php artisan config:cache
php artisan route:cache

exec php artisan serve --host=0.0.0.0 --port=8000
