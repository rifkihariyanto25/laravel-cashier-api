# Manajemen Produk Laravel

Aplikasi Laravel untuk mengelola produk melalui halaman web dan REST API. API ini menjadi sumber data bagi [flutter_tugastigabelas](https://github.com/rifkihariyanto25/flutter_tugastigabelas).

## Fitur

- Tambah, ubah, hapus, dan tampilkan produk
- Unggah gambar produk
- REST API produk pada `/api/product`
- Notifikasi surel saat produk dibuat atau diperbarui

## Teknologi

- Laravel 12
- PHP 8.2
- Yajra DataTables
- Tailwind CSS dan Vite

## Cara Menjalankan

Prasyarat: PHP 8.2 atau lebih baru, Composer, dan Node.js.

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

Sesuaikan koneksi basis data pada berkas `.env` sebelum menjalankan migrasi.

Halaman produk tersedia di `http://localhost:8000/products`.

## Catatan

- Konfigurasi bawaan mencatat surel ke berkas log. Ubah `MAIL_MAILER` pada `.env` untuk mengirim surel sebenarnya.
