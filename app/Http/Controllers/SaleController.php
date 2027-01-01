<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaleRequest;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(): JsonResponse
    {
        // shortcut: hanya 50 terbaru, tambah filter tanggal saat halaman laporan dibuat
        return response()->json([
            'success' => true,
            'data' => Sale::with('items')->latest('id')->limit(50)->get(),
        ]);
    }

    public function store(SaleRequest $request): JsonResponse
    {
        $kode = strtolower($request->validated('kode'));

        if ($sale = Sale::firstWhere('kode', $kode)) {
            return $this->sale($sale);
        }

        try {
            return $this->sale(DB::transaction(fn () => $this->record($kode, $request)), 201);
        } catch (UniqueConstraintViolationException) {
            // Kiriman yang sama tiba bersamaan dan yang lain lebih dulu tersimpan
            return $this->sale(Sale::where('kode', $kode)->firstOrFail());
        }
    }

    public function cancel(Sale $sale): JsonResponse
    {
        DB::transaction(function () use ($sale) {
            $locked = Sale::lockForUpdate()->findOrFail($sale->id);

            if ($locked->dibatalkan_pada) {
                return;
            }

            $locked->update(['dibatalkan_pada' => now()]);

            foreach ($locked->items()->orderBy('product_id')->get() as $item) {
                Product::whereKey($item->product_id)->whereNotNull('stok')->increment('stok', $item->jumlah);
            }
        });

        return $this->sale($sale->refresh());
    }

    private function record(string $kode, SaleRequest $request): Sale
    {
        $items = collect($request->validated('items'))->keyBy('product_id');
        // Dikunci berurutan, supaya dua penjualan bersamaan tidak saling menunggu
        $products = Product::whereKey($items->keys())->orderBy('id')->lockForUpdate()->get();

        $changed = $products->count() !== $items->count()
            || $products->contains(fn ($p) => $this->cents($p->harga) !== $this->cents($items[$p->id]['harga']));
        abort_if($changed, 409, 'Produk atau harganya berubah. Periksa lagi totalnya sebelum menyelesaikan.');

        $total = $products->sum(fn ($p) => $this->cents($p->harga) * $items[$p->id]['jumlah']);
        abort_if($this->cents($request->validated('dibayar')) < $total, 422, 'Uang yang diterima kurang.');

        $sale = Sale::create([
            'kode' => $kode,
            'total' => $total / 100,
            'dibayar' => $request->validated('dibayar'),
        ]);

        foreach ($products as $product) {
            $jumlah = $items[$product->id]['jumlah'];
            $sale->items()->create([
                'product_id' => $product->id,
                'nama' => $product->nama,
                'harga' => $product->harga,
                'jumlah' => $jumlah,
            ]);

            // Boleh minus: barangnya sudah di tangan pembeli, jadi catatan stoknya yang keliru
            if ($product->stok !== null) {
                $product->decrement('stok', $jumlah);
            }
        }

        return $sale;
    }

    private function cents(mixed $amount): int
    {
        return (int) round($amount * 100);
    }

    private function sale(Sale $sale, int $status = 200): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $sale->load('items')], $status);
    }
}
