<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SanPhamController;
use App\Http\Controllers\VariantController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\VoucherController;

// ==================== TRANG CHỦ ====================
Route::get('/',  function () {
    return view('welcome')->with('title', 'Trang chủ');
})->name('home');

// ==================== AUTH ====================
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'postLogin'])->name('login.post');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'postRegister'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==================== ADMIN (auth + role:admin) ====================
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard')->with('title', 'Dashboard');
    })->name('admin.dashboard');

    Route::resource('sanpham', SanPhamController::class);
    Route::resource('variant', VariantController::class);
    Route::resource('vouchers', VoucherController::class);


    Route::get('sanpham/variant-template', [SanPhamController::class, 'variantTemplate'])
        ->name('sanpham.variantTemplate');
});

// ==================== CLIENT (auth + role:client) ====================
Route::prefix('client')->middleware(['auth', 'role:client,admin'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('home');
    })->name('client.dashboard');

    Route::resource('products', ProductController::class);
});

// ==================== CART & CHECKOUT ====================
Route::resource('cart', CartController::class)->except(['update']);
Route::put('/cart/update-all', [CartController::class, 'updateAll'])->name('cart.update_all');
Route::delete('/cart-clear', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');


//  ROUTE ÁP DỤNG / HUỶ VOUCHER
Route::post('/cart/apply-voucher', [CartController::class, 'applyVoucher'])->name('cart.applyVoucher');





// ==================== SEARCH ====================
Route::get('/search', [SearchController::class, 'index'])->name('search');
