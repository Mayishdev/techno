<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController; // Added this

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/register', [AuthController::class,'registerForm'])->name('register');
Route::post('/register', [AuthController::class,'register']);
Route::get('/login', [AuthController::class,'loginForm'])->name('login');
Route::post('/login', [AuthController::class,'login']);
Route::post('/logout', [AuthController::class,'logout'])->name('logout');

Route::middleware(['auth'])->group(function(){

    Route::get('/customer/dashboard',[DashboardController::class,'customer'])
        ->name('customer.dashboard');

    Route::get('/shop/dashboard',[DashboardController::class,'shopOwner'])
        ->name('shop.dashboard');

    Route::get('/admin/dashboard',[DashboardController::class,'admin'])
        ->name('admin.dashboard');

    // NEW FEATURES: Cart & Custom Orders
    Route::post('/cart/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/custom-request', [CartController::class, 'requestCustom'])->name('custom.request');
    
    Route::resource('products', ProductController::class);
});