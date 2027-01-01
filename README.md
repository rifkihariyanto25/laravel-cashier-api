# Laravel Product Management

A Laravel application for managing products through web pages and a REST API. The API is the data source for [flutter-product-list](https://github.com/rifkihariyanto25/flutter-product-list).

## Features

- Add, edit, delete, and list products
- Optional stock count per product
- Product image upload
- Read-only product REST API at `/api/product`
- Email notifications when a product is created or updated

## Tech Stack

- Laravel 12
- PHP 8.2
- DataTables
- Tailwind CSS and Vite

## Getting Started

Prerequisites: PHP 8.2 or later, Composer, and Node.js.

```bash
git clone https://github.com/rifkihariyanto25/laravel-product-api.git
cd laravel-product-api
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

## Tests

```bash
php artisan test
```

## Notes

- There is no login. Anyone who can open `/products` can add, change, and delete products, so run this on a private network, or protect the site with a password on the web server before putting it online.
- The default configuration writes emails to the log file. Change `MAIL_MAILER` in `.env` to send real emails.
