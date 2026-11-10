<?php

use App\Http\Controllers\Seller\HubController;
use App\Http\Controllers\Seller\OrderController;
use Illuminate\Support\Facades\Route;

// Seller routes (own listings and orders).
// Only logged-in users with a verified school email can reach these.

// NOTE(stub): there is no seller_mode column on users yet. Seller mode is a
// session flag toggled from the profile dropdown via POST /seller/mode/{mode}
// (auth + verified only). The local-only ?as=seller query param is a separate
// dev preview override and never used in production flows.
// TODO(backend): add a real seller_mode flag to the account and enforce it in middleware.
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

    // Session-backed seller-mode toggle for the profile dropdown ("Switch to Seller/Buyer Mode").
    Route::post('/mode/{mode}', function (string $mode) {
        session()->put('mode', $mode === 'seller' ? 'seller' : 'buyer');

        return redirect()->back();
    })->where('mode', 'seller|buyer')->name('mode');
});
