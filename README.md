# KinoTower — Laravel 12 coursework

Laravel 12 project implementing the supplied KinoTower schema, Eloquent relations, lookup seed data, and a separate administrator login.

## Requirements and setup

- PHP 8.2+ with PDO MySQL
- Composer
- MySQL 8.4 (or compatible)

```bash
composer install
cp .env.example .env
php artisan key:generate
```

`.env.example` uses `DB_HOST=mysql-8.4` as requested. This host name is intended for a Docker network where the MySQL service/container is called `mysql-8.4`. If Laravel runs directly on the host computer, change `DB_HOST` to `127.0.0.1` (or your MySQL host); set the database name and credentials for your environment.

Create the empty `laravel12` database in phpMyAdmin by importing `database/phpmyadmin-create-database.sql`, or create it manually. If the original skeleton migrations were already run against this database, reset it first with `php artisan migrate:fresh --seed` (this deletes all existing tables and data). For a new/empty database, create the tables and demo data with:

```bash
php artisan migrate --seed
php artisan serve
```

Open `http://127.0.0.1:8000/admin/login`.

The development seeder creates `admin@example.com` with password `change-me-now`; set `ADMIN_EMAIL`, `ADMIN_NAME`, and `ADMIN_PASSWORD` in `.env` before seeding to customize these values. Change the example password before exposing the application to a network. Do not commit `.env`.

The admin film list links each title to a detail page with the film's poster and links, country, genres, review history, and ratings. `php artisan migrate --seed` also inserts six demo films, three demo users, and sample reviews and ratings. Demo user accounts use `demo.ivan@example.test`, `demo.aizhan@example.test`, and `demo.alex@example.test`; each has the development-only password `demo12345`. These are sample accounts, not production credentials.

## Schema covered

The migrations match the supplied PDF: `genders`, `countries`, hierarchical soft-deletable `categories`, `users`, soft-deletable `films`, `category_films`, soft-deletable `reviews`, `ratings`, and `admins`. The relationships include users-to-gender, films-to-country, categories-to-parent/children, films-to-categories, and reviews/ratings-to-user-and-film. Only `categories`, `users`, `films`, and `reviews` use `SoftDeletes`, as specified.

Migrations are the source of truth for table structure. The phpMyAdmin SQL file creates only the empty database; do not import another copy of table definitions before running migrations.

## Tests

```bash
php artisan test
```

## REST API v1

Public endpoints are available below `/api/v1` for films, categories, countries, genders, and approved film reviews. Authentication uses Laravel Sanctum bearer tokens returned by `/auth/signup` and `/auth/signin`; pass them as `Authorization: Bearer <token>` to the protected endpoints. The full request/response contract is implemented in `routes/api.php` and the versioned API controllers.

Run API feature tests with:

```bash
php artisan test --testsuite=Feature
```
