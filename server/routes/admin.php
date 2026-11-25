<?php

use App\Http\Controllers\Admin\DashboardController;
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
});
