# Task Manager in Laravel (Assignment Lec 13)

A complete Task Manager application built with Laravel featuring full Web CRUD, JSON API, filtering, status toggling, validation, and database seeding.

## Setup Instructions

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

> **Note:** Make sure to configure your database credentials in `.env` (or use SQLite by setting `DB_CONNECTION=sqlite` and creating `database/database.sqlite`) before running `php artisan migrate --seed`.
