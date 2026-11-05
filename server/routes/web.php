<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::view('/about', 'about.index')->name('about');
Route::view('/academic-integrity', 'about.academic-integrity')->name('academic-integrity');
Route::view('/blog', 'about.blog')->name('blog');
Route::view('/legal', 'about.legal')->name('about.legal');
Route::view('/terms', 'about.terms')->name('about.terms');
Route::view('/privacy', 'about.privacy')->name('about.privacy');
Route::view('/cookie-settings', 'about.cookie-settings')->name('about.cookie-settings');
Route::view('/cookie-statement', 'about.cookie-statement')->name('about.cookie-statement');
Route::view('/copyright', 'about.copyright')->name('about.copyright');
Route::view('/', 'landing.index')->name('home');
Route::view('/catalog', 'catalog.index')->name('catalog.index');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

Route::middleware('auth')->group(function () {
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::view('/products', 'products.index')->name('products.index');
Route::view('/products/buy', 'products.buy')->name('products.buy');
Route::view('/products/cart', 'products.cart')->name('products.cart');
Route::view('/products/{id}', 'products.show')->name('products.show');

require __DIR__.'/auth.php';

// Role based route files
require __DIR__.'/buyer.php';
require __DIR__.'/seller.php';
require __DIR__.'/admin.php';
