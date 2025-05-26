<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// Existing product web routes
Route::resource('products', ProductController::class);

/*
|--------------------------------------------------------------------------
| API Routes (ditambahkan di sini karena RouteServiceProvider tidak ada)
|--------------------------------------------------------------------------
*/

// API Routes dengan prefix 'api'
Route::prefix('api')->middleware('api')->group(function () {
    // Product API Routes
    Route::apiResource('product', ProductController::class);

    // Test route untuk memastikan API berfungsi
    Route::get('/test', function () {
        return response()->json(['message' => 'API works!']);
    });
});

// Alternative: Manual API routes jika apiResource tidak work
/*
Route::prefix('api')->middleware('api')->group(function () {
    Route::get('/product', [ProductController::class, 'index']);
    Route::post('/product', [ProductController::class, 'store']);
    Route::get('/product/{product}', [ProductController::class, 'show']);
    Route::put('/product/{product}', [ProductController::class, 'update']);
    Route::patch('/product/{product}', [ProductController::class, 'update']);
    Route::delete('/product/{product}', [ProductController::class, 'destroy']);
});
*/