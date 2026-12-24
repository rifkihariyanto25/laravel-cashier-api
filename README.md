# Laravel Product Management

A Laravel application for managing products through web pages and a REST API. The API is the data source for [flutter_tugastigabelas](https://github.com/rifkihariyanto25/flutter_tugastigabelas).

## Features

- Add, edit, delete, and list products
- Product image upload
- Product REST API at `/api/product`
- Email notifications when a product is created or updated

## Tech Stack

- Laravel 12
- PHP 8.2
- Yajra DataTables
- Tailwind CSS and Vite

## Getting Started

Prerequisites: PHP 8.2 or later, Composer, and Node.js.

```bash
git clone https://github.com/rifkihariyanto25/laravel_tugastigabelas.git
cd laravel_tugastigabelas
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
npm run build
php artisan serve
```

Set the database connection in `.env` before running the migrations.

The product page is available at `http://localhost:8000/products`.

## Notes

- The default configuration writes emails to the log file. Change `MAIL_MAILER` in `.env` to send real emails.
