<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SanPhamController;
use App\Http\Controllers\VariantController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CheckoutController;

Route::get('/', function() {

    return view('welcome')->with('title', 'Trang chủ');
}) ->name('home');
// Giao diện đăng nhập (không nằm trong group admin)
Route::get('/login', function() {
    return view('login'); // resources/views/login.blade.php
})->name('login');
Route::get('sanpham/variant-template', [SanPhamController::class, 'variantTemplate'])
    ->name('sanpham.variantTemplate');
// Giao diện quản trị

Route::get('register', [AuthController::class, 'register'])
    ->name('register');
Route::post('register', [AuthController::class, 'postRegister'])
    ->name('register.post');
Route::get('login', [AuthController::class, 'login'])
    ->name('login');
Route::post('login', [AuthController::class, 'postLogin'])
    ->name('login.post');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function() {
    Route::get('/dashboard', function() {
        return view('admin.dashboard')->with('title', 'Dashboard');
    })->name('admin.dashboard');

    // Quản lý sản phẩm
    Route::resource('sanpham', SanPhamController::class);

    // Quản lý biến thể sản phẩm
    Route::resource('variant', VariantController::class);
});

//client routes

Route::resource('products', ProductController::class);
// Route::resource('cart', CartController::class);
Route::delete('/cart-clear', [CartController::class, 'clear'])->name('cart.clear');
Route::resource('cart', CartController::class);
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
