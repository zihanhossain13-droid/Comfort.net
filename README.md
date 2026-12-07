# CMFT Laravel Backend

This folder adds a Laravel 12 backend while keeping the existing frontend files in the Laravel `public` directory unchanged.

## Local setup
1. Install PHP 8.2+ (with the `pdo_mysql` extension), Composer and MySQL/MariaDB (XAMPP works).
2. Create the database (utf8mb4) and load the data. Either:
   - phpMyAdmin: create database `production` -> Import -> `database/mysql/production.sql`, or
   - command line: `mysql -u root -p -e "CREATE DATABASE production CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"` then `mysql -u root -p production < database/mysql/production.sql`
3. In this folder run:
   - `composer install`
   - Copy `.env.example` to `.env` and set `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   - `php artisan key:generate` (only if `APP_KEY` is empty)
   - `php artisan migrate` (only needed for a fresh, empty database; `production.sql` already contains every table and the migration history)
   - `php artisan serve`
3. Open `http://127.0.0.1:8000` for the existing frontend and `/admin` for the dashboard.

## API
- `GET /api/products`
- `GET /api/products/{id}`
- `POST /api/orders`
- `GET /api/orders/{id}`

The admin routes are a starter backend and should be protected with Laravel authentication/authorization before production use.
