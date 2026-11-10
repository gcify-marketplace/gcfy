<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// Admin routes (Platform Administration module).
// auth = logged in, verified = school email confirmed, admin = users.is_admin is 1.
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard: summary cards + the R1–R7 SQL reports
    Route::get('/', DashboardController::class)->name('home');

    // User account management (users.status)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/status', [UserController::class, 'updateStatus'])->name('users.status');

    // Order and meet-up oversight (+ "orders by status" and "sales per store" reports)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
});
