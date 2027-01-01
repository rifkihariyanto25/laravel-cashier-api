<?php

namespace App\Http\Controllers;

use App\Http\Requests\PeriodRequest;
use App\Http\Requests\SaleRequest;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(PeriodRequest $request): JsonResponse
    {
        $period = $request->period();

        // shortcut: paling banyak 200 per periode, tambah halaman bila satu hari melebihi itu
        return response()->json([
            'success' => true,
            'data' => Sale::with('items')
                ->during($period)
                ->latest('waktu')
                ->latest('id')
                ->limit($period ? 200 : 50)
                ->get(),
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
        $items = collect($request->validated('items'));
        $total = $items->sum(fn ($item) => $this->cents($item['harga']) * $item['jumlah']);
        abort_if($this->cents($request->validated('dibayar')) < $total, 422, 'Uang yang diterima kurang.');

        $sale = Sale::create([
            'kode' => $kode,
            'total' => $total / 100,
            'dibayar' => $request->validated('dibayar'),
            // Jam HP yang terlalu maju tidak boleh membuat penjualan di masa depan
            'waktu' => Carbon::parse($request->validated('waktu') ?? 'now')->utc()->min(now()),
        ]);

        // Dikunci berurutan, supaya dua penjualan bersamaan tidak saling menunggu
        $products = Product::whereKey($items->pluck('product_id'))->orderBy('id')->lockForUpdate()->get()->keyBy('id');

        foreach ($items as $item) {
            $product = $products->get($item['product_id']);
            // Nama dan harga saat dijual, walau produknya sudah berubah atau dihapus
            $sale->items()->create([
                'product_id' => $product?->id,
                'nama' => $item['nama'],
                'harga' => $item['harga'],
                'jumlah' => $item['jumlah'],
            ]);

            // Boleh minus: barangnya sudah di tangan pembeli, jadi catatan stoknya yang keliru
            if ($product?->stok !== null) {
                $product->decrement('stok', $item['jumlah']);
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
