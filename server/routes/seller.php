<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\Seller\HubController;
use App\Http\Controllers\Seller\OrderController;
use App\Http\Controllers\Seller\PromotionController;
use App\Http\Controllers\StoreMoneyController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [HubController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [HubController::class, 'products'])->name('products');
    Route::get('/inventory', [HubController::class, 'inventory'])->name('inventory');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders'); // real orders of the user's store
    Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions');
    Route::post('/promotions', [PromotionController::class, 'store'])->name('promotions.store');
    Route::put('/promotions/{promotion}', [PromotionController::class, 'update'])->name('promotions.update');
    Route::patch('/promotions/{promotion}/deactivate', [PromotionController::class, 'deactivate'])->name('promotions.deactivate');
    Route::get('/messages', [ChatController::class, 'inbox'])->name('messages');
    Route::get('/reviews', [HubController::class, 'reviews'])->name('reviews');
    Route::get('/payout', [HubController::class, 'payout'])->name('payout');
    Route::get('/settings', [HubController::class, 'settings'])->name('settings');
    Route::patch('/settings', [HubController::class, 'updateSettings'])->name('settings.update');

    Route::post('/mode/{mode}', function (string $mode) {
        session()->put('mode', $mode === 'seller' ? 'seller' : 'buyer');

        return redirect()->back();
    })->where('mode', 'seller|buyer')->name('mode');
});

// Payment methods and payout requests of the user's store (Seller Hub settings/payout and Vendor Hub).
Route::middleware(['auth', 'verified'])->prefix('store')->name('store.')->group(function () {
    Route::post('/payment-methods', [StoreMoneyController::class, 'storeMethod'])->name('payment-methods.store');
    Route::patch('/payment-methods/{paymentMethod}/default', [StoreMoneyController::class, 'makeDefault'])->name('payment-methods.default');
    Route::delete('/payment-methods/{paymentMethod}', [StoreMoneyController::class, 'destroyMethod'])->name('payment-methods.destroy');
    Route::post('/payouts', [StoreMoneyController::class, 'requestPayout'])->name('payouts.store');
});
