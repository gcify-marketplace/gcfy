<?php

use Illuminate\Support\Facades\Route;

// Seller routes (own listings and orders).
// Only logged-in users with a verified school email can reach these.
Route::middleware(['auth', 'verified'])->prefix('seller')->name('seller.')->group(function () {
    //
});
