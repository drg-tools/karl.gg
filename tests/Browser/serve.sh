#!/bin/sh
set -eu

if [ -f public/hot ]; then
    echo "Stop the Vite dev server before running Playwright against built assets." >&2
    exit 1
fi

if [ -z "${CI:-}" ] || [ ! -f public/dist/manifest.json ]; then
    npm run build
fi

workdir=$(mktemp -d)
trap 'rm -f "$workdir/database.sqlite"; rmdir "$workdir"' EXIT
export APP_ENV=e2e APP_CONFIG_CACHE="$workdir/config.php"
export DB_CONNECTION=sqlite DATABASE_URL='' DB_DATABASE="$workdir/database.sqlite"
touch "$DB_DATABASE"
APP_KEY=$(php -r 'echo "base64:".base64_encode(random_bytes(32));')
export APP_KEY

php artisan migrate --seed --seeder=CharacterSeeder --no-interaction
php artisan app:sync-game-data --apply --no-interaction
php artisan serve --host=127.0.0.1 --port="${APP_URL##*:}" --tries=1 --no-reload --no-interaction
