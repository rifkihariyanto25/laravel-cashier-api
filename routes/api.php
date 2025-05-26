<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Product API Routes
Route::apiResource('product', ProductController::class);

// Alternative jika ingin route lebih spesifik:
// Route::get('/product', [ProductController::class, 'index']);
// Route::post('/product', [ProductController::class, 'store']);
// Route::get('/product/{product}', [ProductController::class, 'show']);
// Route::put('/product/{product}', [ProductController::class, 'update']);
// Route::patch('/product/{product}', [ProductController::class, 'update']);
// Route::delete('/product/{product}', [ProductController::class, 'destroy']);