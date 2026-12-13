# Restaurant Management System

A Laravel-based restaurant operations platform for customer ordering, kitchen workflows, staff coordination, payment verification, delivery, and reviews.

## Features

- Customer Google sign-in and online ordering
- Menu, cart, checkout, reservations, order tracking, and reviews
- Separate admin, kitchen, waiter, and rider portals
- Dine-in payment collection and admin verification
- Takeaway and delivery order workflows
- Customer order-status notifications
- Food-specific ratings and reviews
- Responsive customer and staff pages

## Stack

- Laravel 13 / PHP 8.3+
- MySQL or MariaDB
- Composer
- Node.js and npm (Vite assets)

## Local setup

1. Create a MySQL/MariaDB database and copy `.env.example` to `.env`.
2. Set `APP_URL`, database credentials, and `GOOGLE_CLIENT_ID` in `.env`.
3. Install dependencies and build assets:

```bash
composer install
php artisan key:generate
npm install
npm run build
```

4. Review migration status before applying migrations. Back up an existing database first; never use `migrate:fresh` or `db:wipe` on a database with data.

```bash
php artisan migrate:status
php artisan migrate
php artisan optimize:clear
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Staff portals

- Admin: `/admin/login`
- Kitchen: `/kitchen/login`
- Waiter: `/waiter/login`
- Rider: `/rider/login`

Create staff accounts through the authorized admin workflow.

## Google sign-in

Set `GOOGLE_CLIENT_ID` in the server environment. Configure the deployed domain as an authorized JavaScript origin in Google Cloud Console. Never commit OAuth credentials or production secrets.

## Deployment

GitHub hosts the source code; it does not execute Laravel/PHP. Deploy to a PHP-capable host with PHP 8.3+, Composer, MySQL/MariaDB, HTTPS, writable `storage/` and `bootstrap/cache/`, and the web root pointed to Laravel's `public/` directory. Configure production environment variables in the hosting dashboard, build frontend assets, and run only pending non-destructive migrations after a database backup.

## Security

Do not commit `.env`, database dumps containing customer data, runtime logs, sessions, cache files, `vendor/`, or `node_modules/`. Use `.env.example` only as a template.
