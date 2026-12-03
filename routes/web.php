<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

// Página principal com destaques aleatórios
Route::get('/', [HomeController::class, 'index'])->name('home');

// Contacto
Route::get('/contacto', [HomeController::class, 'contact'])->name('contact');
Route::post('/contacto', [HomeController::class, 'sendContact'])->name('contact.send');

// Products routes
Route::get('/jogos', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->middleware('auth')->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->middleware('auth')->name('products.store');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->middleware('auth')->name('products.edit');
Route::put('/products/{id}', [ProductController::class, 'update'])->middleware('auth')->name('products.update');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->middleware('auth')->name('products.destroy');

// Category filter (public)
Route::get('/categories/{id}/products', [ProductController::class, 'indexByCategory'])->name('categories.products');
Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');

// Categories routes
Route::get('/categories', [CategoryController::class, 'index'])->middleware('auth')->name('categories.index');
Route::get('/categories/create', [CategoryController::class, 'create'])->middleware('auth')->name('categories.create');
Route::post('/categories', [CategoryController::class, 'store'])->middleware('auth')->name('categories.store');
Route::get('/categories/{id}', [CategoryController::class, 'show'])->whereNumber('id')->name('categories.show');
Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->middleware('auth')->name('categories.edit');
Route::put('/categories/{id}', [CategoryController::class, 'update'])->middleware('auth')->name('categories.update');
Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->middleware('auth')->name('categories.destroy');

// Sales routes
Route::get('/sales', [SaleController::class, 'index'])->middleware('auth')->name('sales.index');
Route::post('/sales/{id}', [SaleController::class, 'store'])->middleware('auth')->name('sales.store');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
