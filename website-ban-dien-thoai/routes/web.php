<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SanPhamController;
use App\Http\Controllers\VariantController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MaGiamGiaController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;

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
    Route::resource('ma-giam-gia', MaGiamGiaController::class);
    Route::resource('variant', VariantController::class);

    Route::get('sanpham/variant-template', [SanPhamController::class, 'variantTemplate'])
        ->name('sanpham.variantTemplate');

    Route::resource('donhang', OrderController::class);
    Route::put('donhang/{id}/update-status', [OrderController::class, 'updateStatus'])->name('donhang.updateStatus');
    Route::resource('danhmuc', CategoryController::class);
    Route::resource('khachhang', CustomerController::class);
});

// ==================== CLIENT (auth + role:client) ====================


Route::prefix('client')->middleware(['auth', 'role:client,admin'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('home');
    })->name('client.dashboard');
    Route::resource('products', ProductController::class);
    // Route::resource('checkout', CheckoutController::class)->only(['show']);
});

// ==================== CART & CHECKOUT ====================
Route::resource('cart', CartController::class)->except(['update']);
Route::put('/cart/update-all', [CartController::class, 'updateAll'])->name('cart.update_all');
Route::delete('/cart-clear', [CartController::class, 'clear'])->name('cart.clear');
// Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');

// ==================== SEARCH ====================
Route::get('/search', [SearchController::class, 'index'])->name('search');
// Route::post('/checkout/apply-discount', [CheckoutController::class, 'applyDiscount'])->name('checkout.applyDiscount');
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout/apply-discount', [CheckoutController::class, 'applyDiscount'])->name('checkout.applyDiscount');
Route::post('/checkout/remove-discount', [CheckoutController::class, 'removeDiscount'])->name('checkout.removeDiscount');

// ==================== PAYMENT & VNPAY ====================
Route::middleware(['auth', 'role:client,admin'])->prefix('client')->group(function () {
    // Trang hiển thị form thanh toán
    Route::get('/thanh-toan', [CheckoutController::class, 'paymentForm'])->name('checkout.payment');
    // Xử lý đơn hàng sau khi xác nhận
    Route::post('/thanh-toan', [CheckoutController::class, 'processPayment'])->name('checkout.process');
});

// Trang thanh toán thành công
Route::get('/checkout/success/{order?}', [CheckoutController::class, 'paymentSuccess'])->name('checkout.success');

// VNPay routes (không cần middleware vì VNPay sẽ redirect về)
Route::get('/vnpay/return', [CheckoutController::class, 'vnpayReturn'])->name('vnpay.return');
