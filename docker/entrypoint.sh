#!/bin/sh
set -e

if [ ! -f vendor/autoload.php ]; then
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

if [ "$SKIP_ARTISAN_CACHE" != "true" ]; then
    php artisan config:cache
    php artisan route:cache
fi

exec "$@"
