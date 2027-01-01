# Laravel Product Management

A Laravel application for managing products through web pages and a REST API. The API is the data source for [flutter-product-list](https://github.com/rifkihariyanto25/flutter-product-list).

## Features

- Add, edit, delete, and list products
- Optional stock count per product
- Product image upload
- Read-only product REST API at `/api/product`
- Sales API: record a sale, list and cancel sales, and get the revenue and best sellers of a period. Recording reduces the stock and cancelling returns it
- Email notifications when a product is created or updated

## Tech Stack

- Laravel 12
- PHP 8.2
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

- There is no login. Anyone who can open `/products` can add, change, and delete products, and anyone who can reach the API can record and cancel sales, so run this on a private network, or protect the site with a password on the web server before putting it online.
- The default configuration writes emails to the log file. Change `MAIL_MAILER` in `.env` to send real emails.

## Credits

The typeface is [Bricolage Grotesque](https://github.com/ateliertriay/bricolage) by Atelier Triay, under the SIL Open Font License in `public/huruf/OFL.txt`.
