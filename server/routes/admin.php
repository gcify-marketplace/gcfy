<?php

use App\Http\Controllers\Admin\CustomerCareController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MarketplaceController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('home');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/status', [UserController::class, 'updateStatus'])->name('users.status');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    // Moderation: payout requests (payout_requests) and "Report Seller" reports (store_reports).
    Route::get('/payouts', [ModerationController::class, 'payouts'])->name('payouts.index');
    Route::patch('/payouts/{payout}', [ModerationController::class, 'processPayout'])->name('payouts.process');
    Route::get('/reports', [ModerationController::class, 'reports'])->name('reports.index');
    Route::patch('/reports/{report}', [ModerationController::class, 'resolveReport'])->name('reports.resolve');

    // Customer Support (support_tickets) and Returns & Refunds disputes (order_returns).
    Route::get('/support', [CustomerCareController::class, 'tickets'])->name('support.index');
    Route::post('/support/{ticket}/answer', [CustomerCareController::class, 'answer'])->name('support.answer');
    Route::patch('/support/{ticket}/close', [CustomerCareController::class, 'close'])->name('support.close');
    Route::get('/returns', [CustomerCareController::class, 'returns'])->name('returns.index');

    // Marketplace: categories, campus safe zones, listing moderation, platform promo codes (campaigns).
    Route::get('/catalog', [MarketplaceController::class, 'catalog'])->name('catalog.index');
    Route::post('/categories', [MarketplaceController::class, 'storeCategory'])->name('categories.store');
    Route::patch('/categories/{category}', [MarketplaceController::class, 'updateCategory'])->name('categories.update');
    Route::post('/safe-zones', [MarketplaceController::class, 'storeZone'])->name('zones.store');
    Route::patch('/safe-zones/{zone}', [MarketplaceController::class, 'toggleZone'])->name('zones.toggle');
    Route::patch('/listings/{product}', [MarketplaceController::class, 'moderateListing'])->name('listings.moderate');
    Route::get('/vouchers', [MarketplaceController::class, 'vouchers'])->name('vouchers.index');
    Route::post('/vouchers', [MarketplaceController::class, 'storeVoucher'])->name('vouchers.store');
    Route::patch('/vouchers/{voucher}/end', [MarketplaceController::class, 'endVoucher'])->name('vouchers.end');
});
