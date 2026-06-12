<?php

use App\Http\Controllers\Client\Auth\AuthController as ClientAuthController;
use App\Http\Controllers\Auth\LoginController as AuthController;
use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Client\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('client')->name('client.')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::middleware('auth.client')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    });
});
