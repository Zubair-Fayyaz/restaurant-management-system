# Restaurant Management System

A Laravel restaurant operations platform for customers, kitchen teams, waiters, delivery riders, and administrators.

## Features

- Customer Google sign-in, food menu, cart, checkout, reservations, contact, order tracking, and reviews
- Separate Admin, Kitchen, Waiter, and Rider portals
- Dine-in ordering and waiter payment collection
- Takeaway preparation and counter collection
- Delivery assignment, rider status tracking, and rider payment submissions
- Admin approval/rejection of collected payments
- Customer reviews after payment approval, including dish-specific ratings
- Menu availability and customer-facing ratings
- Responsive customer and staff interfaces

## Technology

- Laravel 13, PHP 8.3+
- MySQL / MariaDB
- Composer
- Node.js and npm (Vite assets)

## Local development (Windows / XAMPP)

1. Create a MySQL/MariaDB database.
2. Copy `.env.example` to `.env`; set database credentials, `APP_URL`, and `GOOGLE_CLIENT_ID`. Never commit `.env`.
3. Install dependencies and build assets:

```bat
composer install
copy .env.example .env
notepad .env
php artisan key:generate
npm install
npm run build
```

4. Back up an existing database and inspect its migration status before applying any migration. For a database already containing the application's legacy restaurant tables, run only migrations that are not yet recorded. Never run `migrate:fresh`, `db:wipe`, or drop tables on a database with data.

```bat
php artisan migrate:status
php artisan migrate --path=database/migrations/2026_12_13_000001_create_waiters_and_payment_verifications.php
php artisan migrate --path=database/migrations/2026_12_13_000002_create_kitchen_users_table.php
php artisan migrate --path=database/migrations/2026_12_13_000003_add_updated_at_to_legacy_users.php
php artisan migrate --path=database/migrations/2026_12_13_000004_add_riders_and_delivery_workflow.php
php artisan migrate --path=database/migrations/2026_12_14_000005_add_food_id_to_reviews_table.php
php artisan optimize:clear
php artisan serve
```

Run only migrations still pending in your database. If your existing database already has a migration recorded, do not run it again. For a new database, review the schema-only SQL file in `database/` before importing it and follow the dated migrations documented above.

Open `http://127.0.0.1:8000`. Configure the same origin in Google Cloud Console for local Google sign-in.

## Staff portals

- Admin: `/admin/login`
- Kitchen: `/kitchen/login`
- Waiter: `/waiter/login`
- Rider: `/rider/login`

Create staff accounts through the authorized admin portal. Payment collection and payment approval are separate: only an admin can approve or reject a submitted payment.

## Deployment

GitHub stores the source code; GitHub Pages cannot run Laravel/PHP. Deploy to a PHP-capable host with PHP 8.3+, Composer, MySQL/MariaDB, HTTPS, writable `storage/` and `bootstrap/cache/`, and the web root pointed to Laravel's `public/` directory. Configure production environment variables in the hosting dashboard, update Google OAuth origins/redirect configuration for the production domain, build assets, and run only reviewed pending migrations after a database backup.

## Repository safety

`.env`, credentials, local databases, runtime logs, sessions, cache files, `vendor/`, `node_modules/`, and generated build output should not be committed. The included legacy SQL files are schema-only exports; do not add real customer/order database backups or data dumps. Rotate credentials if they have ever been exposed in a ZIP or screenshot.

## Operational notes

Customer order-status polling and browser alerts work while the order tracking page is open; they are not guaranteed push notifications after the browser closes. Full production payment gateway integration and hosted production operation require separate provider configuration and end-to-end testing.


## Browser-based development with GitHub Codespaces

The repository includes a Codespaces development container with PHP 8.3, Composer, Node.js, and a MySQL 8 service. To open a live development workspace:

1. Open the repository on GitHub and select **Code → Codespaces → Create codespace on main**.
2. Wait for the container setup to finish. It installs dependencies, imports the schema-only development database, applies the project's compatibility migrations, and starts Laravel.
3. Open the forwarded **8000** port from the **Ports** tab to preview the site in your browser. The preview runs inside your Codespace; it is not a permanent public production deployment.
4. To test Google sign-in, put your Google Web Client ID in the Codespace .env as GOOGLE_CLIENT_ID=... , then add the Codespaces forwarded HTTPS origin shown in the Ports tab to Google Cloud Console's authorized JavaScript origins. Do not commit .env or OAuth secrets.

The development setup imports only the schema-only SQL file and starts with an empty development database. It does not copy your local XAMPP database or customer/order records. The normal full php artisan migrate command is intentionally not used because the project uses a legacy users table; the setup runs the relevant migrations individually.

GitHub Actions also runs Composer validation, frontend asset compilation, and PHP syntax checks on pushes and pull requests. A green workflow confirms those checks passed; it does not replace end-to-end testing of the restaurant workflows.
