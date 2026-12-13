#!/usr/bin/env bash
set -euo pipefail

cd /workspaces/restaurant-management-system

echo "Installing PHP dependencies..."
composer install

echo "Installing frontend dependencies and building assets..."
npm install
npm run build

if [ ! -f .env ]; then
  cp .env.example .env
fi

php artisan key:generate --force

echo "Waiting for MySQL..."
until mysqladmin ping -h db -uroot -proot --silent; do
  sleep 2
done

echo "Preparing the development database..."
mysql -h db -uroot -proot -e "CREATE DATABASE IF NOT EXISTS restaurant_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -h db -uroot -proot restaurant_db < database/restaurant_schema.sql

# The project retains a legacy users table. Run its compatibility migrations
# and the supporting Laravel tables individually; do not run the default
# create_users_table migration against this legacy schema.
php artisan migrate --path=database/migrations/0001_01_01_000001_create_cache_table.php --force
php artisan migrate --path=database/migrations/0001_01_01_000002_create_jobs_table.php --force
php artisan migrate --path=database/migrations/2026_12_13_000001_create_waiters_and_payment_verifications.php --force
php artisan migrate --path=database/migrations/2026_12_13_000002_create_kitchen_users_table.php --force
php artisan migrate --path=database/migrations/2026_12_13_000003_add_updated_at_to_legacy_users.php --force
php artisan migrate --path=database/migrations/2026_12_13_000004_add_riders_and_delivery_workflow.php --force
php artisan migrate --path=database/migrations/2026_12_14_000005_add_food_id_to_reviews_table.php --force

php artisan optimize:clear

echo
echo "Development environment is ready."
echo "The Laravel preview will be available on forwarded port 8000."
echo "Set GOOGLE_CLIENT_ID in .env and add your Codespaces forwarded URL to Google OAuth origins to test Google sign-in."
