<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::view('/about', 'about.index')->name('about');
Route::view('/academic-integrity', 'about.academic-integrity')->name('academic-integrity');
Route::view('/blog', 'about.blog')->name('blog');
Route::view('/', 'home')->name('home');
Route::view('/catalog', 'catalog.index')->name('catalog.index');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::view('/products', 'products.index')->name('products.index');
Route::view('/products/{id}', 'products.show')->name('products.show');

require __DIR__.'/auth.php';

// Role based route files
require __DIR__.'/buyer.php';
require __DIR__.'/seller.php';
require __DIR__.'/admin.php';
