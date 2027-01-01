<?php

namespace App\Http\Controllers;

use App\Http\Requests\PeriodRequest;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    public function __invoke(PeriodRequest $request): JsonResponse
    {
        $sales = Sale::during($request->period())->whereNull('dibatalkan_pada');

        return response()->json([
            'success' => true,
            'data' => [
                'omzet' => (float) (clone $sales)->sum('total'),
                'transaksi' => (clone $sales)->count(),
                // Per nama, karena produknya bisa sudah dihapus
                'terlaris' => SaleItem::whereIn('sale_id', $sales->select('id'))
                    ->selectRaw('nama, SUM(jumlah) AS jumlah')
                    ->groupBy('nama')
                    ->orderByDesc('jumlah')
                    ->orderBy('nama')
                    ->limit(5)
                    ->get()
                    ->map(fn ($item) => ['nama' => $item->nama, 'jumlah' => (int) $item->jumlah]),
            ],
        ]);
    }
}
