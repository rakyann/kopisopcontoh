<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('menu')->name('menu.')->group(function () {
    Route::get('/', [MenuController::class, 'index'])->name('index');
    Route::get('/{menuItem:slug}', [MenuController::class, 'show'])->name('show');
});

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [MenuController::class, 'cart'])->name('index');
    Route::post('/add', [MenuController::class, 'addToCart'])->name('add');
    Route::patch('/update', [MenuController::class, 'updateCart'])->name('update');
    Route::delete('/remove/{menuItemId}', [MenuController::class, 'removeFromCart'])->name('remove');
    Route::post('/checkout', [MenuController::class, 'checkoutCart'])->name('checkout');
});

Route::post('/reservasi', [ReservationController::class, 'store'])->name('reservations.store');
