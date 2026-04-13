#!/bin/sh
set -eu

echo "Waiting for PostgreSQL..."
until php bin/console doctrine:database:create --if-not-exists --no-interaction >/dev/null 2>&1; do
  sleep 2
done

echo "Applying migrations..."
php bin/console doctrine:migrations:migrate --no-interaction --all-or-nothing

echo "Seeding demo data if needed..."
php bin/console app:seed-playground --no-interaction

chown -R www-data:www-data var

exec "$@"
