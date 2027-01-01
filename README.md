# Laci: Cashier API

The backend of the Laci cashier app, built with Laravel. It manages products through web pages, and records sales and reports through a REST API. The app is [flutter-cashier-app](https://github.com/rifkihariyanto25/flutter-cashier-app).

## Features

- Add, edit, delete, and list products
- Optional stock count per product
- Product image upload
- Read-only product REST API at `/api/product`
- Sales API: record a sale, list and cancel sales, and get the revenue and best sellers of a period. Recording reduces the stock and cancelling returns it
- One optional password for the product pages and the API
- Email notifications when a product is created or updated

## Tech Stack

- Laravel 12
- PHP 8.2

## Project Structure

| Path | Contents |
|---|---|
| `app/Http/Controllers/` | Products, sales, and the report |
| `app/Http/Middleware/ShopPassword.php` | The optional shop password |
| `app/Http/Requests/` | Validation of products, sales, and periods |
| `app/Mail/` | Product notifications |
| `database/` | Migrations and sample data |
| `resources/views/products/` | Product pages |
| `routes/` | Web and API routes |
| `docs/hosting.md` | Hosting guide |
| `tests/Feature/` | Tests of the pages and the API |

## Getting Started

Prerequisites: PHP 8.2 or later and Composer.

```bash
git clone https://github.com/rifkihariyanto25/laravel-cashier-api.git
cd laravel-cashier-api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed # optional: sample products and sales
php artisan storage:link
php artisan serve
```

Set the database connection in `.env` before running the migrations.

The product page is available at `http://localhost:8000/products`.

To put it online, follow the [hosting guide](docs/hosting.md) (in Indonesian).

## Sales API

| Request | Result |
|---|---|
| `GET /api/sales` | The latest 50 sales with their items, or up to 200 within a period |
| `GET /api/report` | Revenue, number of sales, and the five best sellers, without cancelled sales |
| `POST /api/sales` | Records a sale |
| `POST /api/sales/{kode}/cancel` | Cancels a sale and returns its stock |

```json
{
  "kode": "7f0c9a52-5f0e-4a3c-9d7b-0a4b8f0f1c11",
  "dibayar": 50000,
  "waktu": "2026-12-30T18:30:00+07:00",
  "items": [{ "product_id": 1, "nama": "Kopi", "harga": 12500, "jumlah": 2 }]
}
```

The two `GET` requests take a period as `dari` and `sampai`, for example `?dari=2026-12-30T00:00:00%2B07:00&sampai=2026-12-31T00:00:00%2B07:00`. The end is not included.

`kode` is a UUID made by the client. Sending the same one again returns the first sale instead of recording a second. `nama`, `harga`, and `waktu` are those at the moment of sale, so a sale made offline is accepted even when the product was changed or deleted in the meantime. Stock can go below zero, which means the count was wrong.

## Tests

```bash
php artisan test
```

## Notes

- There are no user accounts. Set `SHOP_PASSWORD` in `.env` to require one password, sent as HTTP Basic authentication, on every page and API request. Without it, anyone who can reach the server can change products and record or cancel sales.
- The default configuration writes emails to the log file. Change `MAIL_MAILER` in `.env` to send real emails.
- The typeface is [Bricolage Grotesque](https://github.com/ateliertriay/bricolage) by Atelier Triay, under the SIL Open Font License in `public/huruf/OFL.txt`.
