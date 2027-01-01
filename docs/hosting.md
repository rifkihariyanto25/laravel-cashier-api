# Panduan hosting

Panduan ini memasang backend Laci di hosting bersama (cPanel) atau VPS, lalu menghubungkan aplikasi kasir di HP.

## Yang dibutuhkan

- Hosting dengan PHP 8.2 atau lebih baru, MySQL atau MariaDB, dan akses Terminal atau SSH
- Composer dan Git di hosting itu. Keduanya biasanya sudah ada di cPanel yang punya menu **Terminal**
- Domain atau subdomain dengan HTTPS, misalnya `toko.contoh.com`

Node.js tidak dibutuhkan.

## 1. Siapkan database dan subdomain

1. Di cPanel, buka **MySQL Databases**. Buat satu database dan satu pengguna, lalu beri pengguna itu semua hak atas database tersebut.
2. Buka **Domains**, lalu buat subdomain. Isi **Document Root** dengan `laci/public`, bukan `laci`. Kalau keliru, berkas `.env` yang berisi kata sandi bisa terbaca orang lain.
3. Pastikan versi PHP subdomain itu 8.2 atau lebih baru (menu **MultiPHP Manager** atau **Select PHP Version**).

## 2. Pasang kodenya

Buka **Terminal**, lalu jalankan:

```bash
cd ~
git clone https://github.com/rifkihariyanto25/laravel-product-api.git laci
cd laci
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Kalau cPanel sudah membuat folder `laci` dan `git clone` menolak, hapus dulu folder kosong itu.

## 3. Isi `.env`

Ubah baris berikut lewat **File Manager** atau `nano .env`:

```ini
APP_ENV=production
APP_DEBUG=false
APP_URL=https://toko.contoh.com

SHOP_PASSWORD="kata sandi yang panjang"

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=nama_pengguna
DB_PASSWORD="kata sandi database"
```

- Hapus tanda `#` di depan baris `DB_`.
- **`SHOP_PASSWORD` wajib diisi.** Kalau kosong, siapa pun yang tahu alamatnya bisa menghapus produk, membaca omzet, dan mencatat penjualan palsu.
- `APP_DEBUG` harus `false`, karena halaman galat bisa menampilkan isi `.env`.
- Biarkan `MAIL_MAILER=log`, supaya tidak ada email yang terkirim keluar.

## 4. Siapkan datanya

```bash
php artisan migrate --force
php artisan storage:link
php artisan config:cache
```

Setiap kali `.env` diubah, jalankan lagi `php artisan config:cache`.

Untuk mencoba dulu dengan data contoh, jalankan `php artisan db:seed --force`. Perintah ini tidak menambah apa pun kalau sudah ada produk atau penjualan. **Jangan dijalankan di toko yang sudah mulai berjualan.** Untuk mengosongkan semuanya lagi sebelum mulai berjualan, jalankan `php artisan migrate:fresh --force`. Perintah terakhir ini menghapus seluruh data.

## 5. Periksa

1. Buka `https://toko.contoh.com`. Browser meminta nama dan kata sandi. Nama boleh diisi apa saja, kata sandinya `SHOP_PASSWORD`.
2. Tambahkan satu produk berfoto, lalu pastikan fotonya tampil.
3. Buka `https://toko.contoh.com/.env`. Yang muncul harus halaman galat atau permintaan kata sandi. Kalau isi berkasnya terlihat, perbaiki Document Root di langkah 1, lalu ganti semua kata sandi.

## 6. Hubungkan HP

1. Pasang APK dari [halaman rilis](https://github.com/rifkihariyanto25/flutter-product-list/releases).
2. Buka Laci, tekan **Atur server**.
3. Isi alamat `toko.contoh.com` dan kata sandi toko, lalu tekan **Simpan**. Aplikasi mencoba dulu alamat itu sebelum menyimpannya.

Alamat dan kata sandi bisa diubah lagi dari **Laporan**, tombol bergambar awan.

## Memperbarui

Cadangkan dulu databasenya, lalu:

```bash
cd ~/laci
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
```

Penjualan yang dibuat selama server mati tersimpan di HP dan terkirim sendiri setelah server hidup.

## Mencadangkan

Hosting bisa rusak, jadi simpan salinan di luar hosting secara rutin:

```bash
mysqldump -u nama_pengguna -p nama_database > ~/laci-$(date +%F).sql
```

Unduh berkas itu, ditambah folder `storage/app/public` yang berisi foto produk.

## Kalau ada masalah

| Gejala | Yang diperiksa |
| --- | --- |
| Halaman "500 Server Error" | Baris terakhir `storage/logs/laravel.log`. Folder `storage` dan `bootstrap/cache` harus bisa ditulisi |
| Kata sandi selalu ditolak | Jalankan `php artisan config:cache` setelah mengubah `.env`. Tulis kata sandi di antara tanda kutip |
| "Terlalu banyak percobaan" | Tunggu satu menit. Sepuluh kata sandi salah dari satu alamat internet akan dihentikan sementara |
| Foto produk tidak tampil | Jalankan `php artisan storage:link`, dan periksa `APP_URL` |
| HP tidak terhubung | Buka alamat yang sama di browser HP. Kalau HTTPS-nya bermasalah, terbitkan ulang lewat **SSL/TLS Status** |

## Batas keamanannya

- Kata sandi toko sama untuk semua orang. Siapa pun yang mengetahuinya bisa mengubah produk dan melihat omzet, termasuk kasir.
- Ganti kata sandi kalau ada karyawan yang keluar, lalu isi ulang di setiap HP.
- Kata sandi tersimpan di HP tanpa enkripsi tambahan, jadi pakai kunci layar.
- Foto produk bisa dibuka tanpa kata sandi oleh orang yang tahu alamat berkasnya.
