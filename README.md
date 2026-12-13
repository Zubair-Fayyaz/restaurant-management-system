# Restaurant Management System

A Laravel-based restaurant ordering and operations platform with customer ordering, staff workflows, payment verification, and reviews.

## Features

- Google sign-in for customers
- Home page, food menu, cart, checkout, reservations, contact, order tracking, and reviews
- Dine-in workflow: kitchen preparation → waiter collects payment → admin verifies payment → customer review
- Takeaway workflow: kitchen preparation → ready for pickup → payment collection → admin verification → customer review
- Delivery workflow: kitchen preparation → rider assignment → out for delivery → delivered → payment submission → admin verification → customer review
- Separate admin, kitchen, waiter, and rider portals
- Menu availability and individual food ratings
- Admin overview for orders, payments, menu, staff, riders, reservations, messages, and reviews
- Responsive customer and staff interfaces

## Technology

- Laravel 13
- PHP 8.3+
- MariaDB / MySQL
- Composer
- Vite / npm (for rebuilding frontend assets)

## Local installation (Windows / XAMPP)

1. Install PHP with Laravel-required extensions, Composer, Node.js, and XAMPP.
2. Create a MySQL/MariaDB database.
3. Copy `.env.example` to `.env` and set your local database credentials and Google OAuth Web Client ID.
4. Install dependencies and generate an app key:

```bat
composer install
copy .env.example .env
notepad .env
php artisan key:generate
npm install
npm run build
```

5. For a **new database**, review `database/restaurant_schema.sql` and import its schema-only structure first. Then apply the dated migrations in order as described below.
6. For an **existing legacy database**, back it up first and run only migrations that are not already recorded in its `migrations` table. Never run `migrate:fresh` or `db:wipe` on a database containing data.

The project includes compatibility migrations for staff/payment workflows, kitchen accounts, legacy user timestamps, delivery/rider workflows, and food-specific review ratings. Check the actual database migration status before applying them. Example:

```bat
php artisan migrate:status
php artisan migrate --path=database/migrations/2026_12_14_000005_add_food_id_to_reviews_table.php
php artisan optimize:clear
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Google sign-in

Set `GOOGLE_CLIENT_ID` in `.env`. In Google Cloud Console, configure the exact authorized JavaScript origin and callback/origin required by the implementation and your deployed domain. Never commit OAuth secrets or production credentials.

## Staff portal paths

- Admin: `/admin/login`
- Kitchen: `/kitchen/login`
- Waiter: `/waiter/login`
- Rider: `/rider/login`

Create staff accounts from the admin portal. Staff passwords should be stored as hashes. Payment submissions require admin verification.

## Deployment

GitHub stores the source code; **GitHub Pages does not run Laravel/PHP applications**. To make this a live website, deploy it to a PHP-capable hosting provider with PHP 8.3+, Composer, a persistent MySQL/MariaDB database, HTTPS, and a document root pointed at Laravel's `public/` directory.

Configure production environment variables on the host (never in GitHub), run Composer install in production mode, build frontend assets, run only the required non-destructive migrations after backing up the database, and configure the web server to route requests through `public/index.php`.

A public production deployment also needs:
- A production database and backups
- HTTPS and correct `APP_URL`
- Google OAuth authorized domain/origin configuration
- Secure mail configuration if email notifications are enabled
- Writable Laravel `storage/` and `bootstrap/cache/`
- Queue/scheduler workers if enabled by the deployment configuration

## Security and repository hygiene

- `.env`, secrets, local databases, runtime logs, `vendor/`, `node_modules/`, and generated build output are excluded from source control.
- Use `.env.example` only as a template; never put real passwords, API keys, OAuth secrets, or customer data in it.
- The included SQL file is intended to contain schema only. Do not commit real database backups or customer/order exports.
- Change any credentials that may previously have been shared in screenshots, chat, or a ZIP archive.

## Important operational notes

- Browser order notifications are shown while the relevant customer page is open; they are not guaranteed push notifications when the browser is closed.
- Payment collection and payment approval are separate actions. Only an authorized admin should approve or reject submitted payments.
- Back up existing data before applying migrations. Do not run destructive reset commands on a live or populated database.
