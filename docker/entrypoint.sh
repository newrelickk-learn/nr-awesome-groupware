#!/bin/sh
set -e

until php artisan db:show --json > /dev/null 2>&1; do
  echo "Waiting for MySQL..."
  sleep 2
done

php artisan migrate --force --seed
php artisan serve --host=0.0.0.0 --port=8080
