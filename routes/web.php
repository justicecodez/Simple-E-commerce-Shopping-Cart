<?php

use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});


Route::group(['as' => 'auth.', 'middleware' => ['auth', 'verified']], function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/products', [ProductController::class, 'index'])->name('product');
    Route::get('/cart',     [CartController::class, 'index'])->name('cart');

    Route::post('/cart/items',          [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/items/{item}',    [CartController::class, 'update'])->name('cart.update');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::delete('/cart/items/{item}', [CartController::class, 'destroy'])->name('cart.destroy');
});

require __DIR__ . '/auth.php';
