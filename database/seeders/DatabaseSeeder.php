<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/** Data contoh: barang warung dan penjualan tujuh hari terakhir. */
class DatabaseSeeder extends Seeder
{
    private const PRODUCTS = [
        ['Telur 1 kg', 28000, 4],
        ['Mi instan goreng', 3500, 48],
        ['Beras 5 kg', 74000, 12],
        ['Susu UHT 1 L', 19000, 9],
        ['Kopi sachet', 2000, 60],
        ['Roti tawar', 16000, 7],
        ['Minyak goreng 1 L', 18500, 15],
        ['Sabun mandi', 5000, 3],
        ['Sarden kaleng', 13000, 10],
        ['Kerupuk', 1000, null],
        ['Teh celup', 8000, 11],
        ['Air mineral 600 ml', 4000, 36],
    ];

    public function run(): void
    {
        if (Product::exists() || Sale::exists()) {
            $this->command?->warn('Sudah ada produk atau penjualan, jadi data contoh tidak ditambahkan.');

            return;
        }

        $products = collect(self::PRODUCTS)->map(fn ($p) => Product::create([
            'nama' => $p[0], 'harga' => $p[1], 'stok' => $p[2],
        ]));

        foreach (range(0, 6) as $day) {
            foreach (range(8, 20, 2) as $n => $hour) {
                $time = Carbon::today('Asia/Jakarta')->subDays($day)->setTime($hour, ($day * 7 + $hour) % 60);

                if ($time->isFuture()) {
                    continue;
                }

                // Pola tetap, supaya hasilnya sama setiap kali dijalankan
                $items = collect([$n + $day, $n * 2 + 4, 1])
                    ->map(fn ($i) => $products[$i % $products->count()])
                    ->unique('id')
                    ->values()
                    ->map(fn ($product, $i) => [
                        'product_id' => $product->id,
                        'nama' => $product->nama,
                        'harga' => $product->harga,
                        'jumlah' => ($i + $n + $day) % 3 + 1,
                    ]);
                $total = $items->sum(fn ($item) => $item['harga'] * $item['jumlah']);

                Sale::create([
                    'kode' => (string) Str::uuid(),
                    'total' => $total,
                    'dibayar' => ceil($total / 10000) * 10000,
                    'waktu' => $time->utc(),
                ])->items()->createMany($items);
            }
        }
    }
}
