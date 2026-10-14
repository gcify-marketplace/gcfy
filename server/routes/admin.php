<?php

use Illuminate\Support\Facades\Route;

// Admin routes (moderation and vendor approval).
// Only logged-in users with a verified school email can reach these.
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    //
});
