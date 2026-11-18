<?php

use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ShippingServiceController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// ----------- Autentikasi -----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ----------- Rute Katalog Publik (M4.2) -----------
Route::get('/', [ProductCatalogController::class, 'index'])->name('shop.index');
Route::get('/produk/{product:slug}', [ProductCatalogController::class, 'show'])->name('shop.show');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', fn () => view('placeholder', ['title' => 'Dashboard Admin (sementara)']))->name('dashboard');

    // ----------- Modul Admin (Produk, Stok, & Ekspedisi) -----------
    Route::resource('products', ProductController::class);
    Route::resource('stock', StockController::class);
    Route::resource('shipping', ShippingServiceController::class);
});

// ----------- Rute Antisipasi Redirect Middleware Guest -----------
Route::get('/home', fn () => redirect('/'));