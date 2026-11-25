<?php

use App\Http\Controllers\Seller\HubController;
use App\Http\Controllers\Seller\OrderController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [HubController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [HubController::class, 'products'])->name('products');
    Route::get('/inventory', [HubController::class, 'inventory'])->name('inventory');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders'); // real orders of the user's store
    Route::view('/promotions', 'seller.promotions')->name('promotions');
    Route::view('/messages', 'seller.messages')->name('messages');
    Route::get('/reviews', [HubController::class, 'reviews'])->name('reviews');
    Route::get('/payout', [HubController::class, 'payout'])->name('payout');
    Route::view('/settings', 'seller.settings')->name('settings');

    Route::post('/mode/{mode}', function (string $mode) {
        session()->put('mode', $mode === 'seller' ? 'seller' : 'buyer');

        return redirect()->back();
    })->where('mode', 'seller|buyer')->name('mode');
});
