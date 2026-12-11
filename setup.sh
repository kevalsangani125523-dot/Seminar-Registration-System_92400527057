#!/usr/bin/env bash
# One-step local setup for the Seminar Registration app.
set -euo pipefail
cd "$(dirname "$0")"

command -v php >/dev/null || { echo "PHP 8.3+ is required."; exit 1; }
command -v composer >/dev/null || { echo "Composer is required."; exit 1; }

composer install
[ -f .env ] || cp .env.example .env
php artisan key:generate
mkdir -p database
touch database/database.sqlite
php artisan migrate --seed --force

echo
echo "Done. Start the app with:  php artisan serve"
