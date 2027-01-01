<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Hanya baca: API ini tanpa login, produk dikelola lewat halaman web
Route::apiResource('product', ProductController::class)->only(['index', 'show']);
