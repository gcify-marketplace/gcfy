<?php

use Illuminate\Support\Facades\Route;

// Buyer routes (browsing history, cart, orders, messages).
// Only logged-in users with a verified school email can reach these.
Route::middleware(['auth', 'verified'])->group(function () {
    //
});
