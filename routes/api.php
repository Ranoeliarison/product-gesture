<?php

use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\Admin\StockMouvementController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Client\ProductController as ClientProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques (auth)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return response()->json(['message' => 'Bienvenue sur l\'API de gestion de produits']);
});
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Routes protégées (token Sanctum requis)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Admin
    Route::middleware('api.admin')->prefix('admin')->group(function () {
        Route::apiResource('products', AdminProductController::class);
        Route::apiResource('categories', AdminCategoryController::class);
        Route::get('stock', [StockMouvementController::class, 'index']);
        Route::post('stock', [StockMouvementController::class, 'store']);
    });

    // Client
    Route::middleware('api.client')->prefix('client')->group(function () {
        Route::get('products', [ClientProductController::class, 'index']);
        Route::get('products/{product}', [ClientProductController::class, 'show']);
    });
});
