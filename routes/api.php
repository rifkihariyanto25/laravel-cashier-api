<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

// Produk hanya bisa dibaca: API ini tanpa login, produk dikelola lewat halaman web
Route::apiResource('product', ProductController::class)->only(['index', 'show']);

Route::get('sales', [SaleController::class, 'index']);
Route::post('sales', [SaleController::class, 'store']);
Route::post('sales/{sale:kode}/cancel', [SaleController::class, 'cancel']);
Route::get('report', ReportController::class);
