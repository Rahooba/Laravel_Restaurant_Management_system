<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
// getting home controller
use App\Http\Controllers\HomeController;

// getting category controller
use App\Http\Controllers\CategoryController;
// getting meal controller
use App\Http\Controllers\MealController;
// making route for home controller
Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/category/{id}', [HomeController::class, 'category'])->name('category.filter');

Route::get('/', function () {
    return view('welcome');
});

// get the admin-layout page route
Route::get('/admin-layout', function () {
    return view('layouts.admin-layout');
})->name('admin-layout');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // making route for category controller
    Route::resource('categories', CategoryController::class);

    // making route for meal controller
    Route::resource('meals', MealController::class);
});

require __DIR__.'/auth.php';
// importing cart controller
use App\Http\Controllers\CartController;

// card routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/add/{meal}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// order routes
use App\Http\Controllers\OrderController;
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

// dashboard routes
use App\Http\Controllers\DashboardController;

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
