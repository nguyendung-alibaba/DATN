<?php

use Illuminate\Support\Facades\Broadcast;

use App\Events\NewChatMessage;
// use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientAuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\SanPhamController;
use App\Http\Controllers\VariantController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DanhMucSanPhamController;
use App\Http\Controllers\DonHangController;
use App\Http\Controllers\MaGiamGiaController;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ThongKeController;
use App\Http\Controllers\DiaChiController;
use App\Http\Controllers\HoanTraDonHangController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReviewController;


Broadcast::routes();

// ==================== TRANG CHỦ ====================
Route::get('/',  function () {
    return view('welcome')->with('title', 'Trang chủ');
})->name('home');
Route::get('/client',  function () {
    return view('client.profile')->with('title', 'Trang chủ');
})->name('client.profile');
// ==================== AUTH ====================

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'postLogin'])->name('login.post');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'postRegister'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// ==================== ADMIN (auth + role:admin) ====================
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/thong-ke', [ThongKeController::class, 'index'])->name('thong-ke.index');
    Route::get('/thong-ke/export', [ThongKeController::class, 'export'])->name('thong-ke.export');
    // routes/web.php
    
    Route::get('reviews', [ReviewController::class, 'index'])->name('admin.reviews.index');
    Route::post('reviews/{id}/approve', [ReviewController::class, 'approve'])->name('admin.reviews.approve');
    Route::post('reviews/{id}/hide', [ReviewController::class, 'hide'])->name('admin.reviews.hide');
    Route::delete('reviews/{id}', [ReviewController::class, 'destroy'])->name('admin.reviews.destroy');

    Route::resource('categories', DanhMucSanPhamController::class);
    Route::resource('users', UserController::class);
    Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
        Route::get('account', [AccountController::class, 'index'])->name('account.index');
        Route::get('account/edit', [AccountController::class, 'edit'])->name('account.edit');
        Route::post('account/update', [AccountController::class, 'update'])->name('account.update');

        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('account/password', [AccountController::class, 'editPassword'])->name('account.password');
        Route::post('account/password', [AccountController::class, 'updatePassword'])->name('account.password.update');
    });

    // dang ki dang nhap admin


    Route::resource('sanpham', SanPhamController::class);
    Route::resource('don-hang', DonHangController::class);
    Route::post('/don-hang/{id}/xac-nhan', [DonHangController::class, 'xacNhan'])->name('donhang.confirm');
    // Route::post('/admin/hoan-tra/hoan-tien/{id}', [DonHangController::class, 'hoanTien'])->name('admin.hoantra.hoanTien.post');


    Route::resource('ma-giam-gia', MaGiamGiaController::class);
    Route::resource('variant', VariantController::class);

    Route::get('sanpham/variant-template', [SanPhamController::class, 'variantTemplate'])
        ->name('sanpham.variantTemplate');
});
// Các route mở rộng cho xử lý trạng thái đơn hàng
Route::prefix('admin/don-hang')->name('admin.donhang.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('{id}/xac-nhan', [DonHangController::class, 'xacNhan'])->name('confirm');
    Route::get('{id}/huy', [DonHangController::class, 'huyDon'])->name('cancel');
    Route::get('{id}/giao-hang', [DonHangController::class, 'giaoHang'])->name('shipping');
    Route::get('{id}/hoan-thanh', [DonHangController::class, 'hoanThanh'])->name('complete');
    Route::get('{id}/tra-hang', [DonHangController::class, 'traHang'])->name('return');
});
// Hiển thị danh sách đơn hàng của người dùng
Route::get('/don-hang', [DonHangController::class, 'clientIndex'])->name('client.donhang.index');

// Xác nhận đã nhận hàng
Route::post('/don-hang/{id}/hoan-thanh', [DonHangController::class, 'hoanThanhClient'])->name('client.donhang.hoanThanh');

// Trang chi tiết đơn hàng (tuỳ chọn)
Route::get('/don-hang/{id}', [DonHangController::class, 'clientShow'])->name('client.donhang.show');


Route::post('/admin/upload-temp-image', function (Request $request) {
    // THÊM ĐOẠN XÁC THỰC NÀY
    $request->validate([
        'file' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // Yêu cầu là ảnh, định dạng phổ biến, tối đa 2MB
    ]);
    // KẾT THÚC ĐOẠN XÁC THỰC

    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $originalExtension = $file->getClientOriginalExtension();
        $fileName = 'temp_' . Str::random(20) . '.' . $originalExtension;

        $path = $file->storeAs('public/temp_uploads', $fileName);

        return response()->json([
            'success' => true,
            'url' => Storage::url($path),
            'temp_path' => $path
        ]);
    }


    return response()->json(['success' => false, 'message' => 'No file uploaded.'], 400);
})->name('upload.temp.image');

// ==================== CLIENT (auth + role:client) ====================


Route::prefix('client')->middleware(['auth', 'role:client,admin'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('home');
    })->name('client.dashboard');
    Route::get('/uu-diem', [PageController::class, 'uuDiem'])->name('uuDiem');

    // Route for the Contact page
    Route::get('/lien-he', [PageController::class, 'lienHe'])->name('lienHe');

    // Route for the Policy page
    Route::get('/chinh-sach', [PageController::class, 'chinhSach'])->name('chinhSach');


    Route::get('/donhang/{id}/get-products', [DonHangController::class, 'getProductsForReview']);
    // dang ki dang nhap client 
    Route::post('/dang-nhap', [ClientAuthController::class, 'login'])->name('client.login');
    Route::post('/dang-ky', [ClientAuthController::class, 'register'])->name('client.register');
    Route::post('/dang-xuat', [ClientAuthController::class, 'logout'])->name('client.logout');

    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::resource('products', ProductController::class);
    // Route mở rộng cho trạng thái đơn hàng
    Route::post('don-hang/{id}/xac-nhan', [DonHangController::class, 'xacNhan'])->name('donhang.confirm');
    Route::post('don-hang/{id}/huy', [DonHangController::class, 'huyDon'])->name('donhang.huy');
    Route::post('don-hang/{id}/giao-hang', [DonHangController::class, 'giaoHang'])->name('donhang.giaohang');
    Route::post('don-hang/{id}/nhan-hang', [DonHangController::class, 'hoanThanhClient'])->name('client.donhang.nhanhang');
    Route::post('don-hang/{id}/hoan-thanh', [DonHangController::class, 'hoanThanh'])->name('donhang.hoanthanh');
    Route::post('don-hang/{id}/giao-that-bai', [DonHangController::class, 'giaoThatBai'])->name('donhang.thatbai');
    Route::post('don-hang/{id}/nhanve', [DonHangController::class, 'nhanVeKho'])->name('donhang.nhanve');

    Route::post('don-hang/{id}/tra-hang', [DonHangController::class, 'traHang'])->name('donhang.trahang');
    // web.php
    Route::post('don-hang/{id}/confirm-complete', [DonHangController::class, 'xacNhanHoanThanh'])->name('donhang.confirm-complete');
    Route::get('don-hang/{id}/khieu-nai', [DonHangController::class, 'formKhieuNai'])->name('donhang.khieunai');
    Route::post('don-hang/{id}/khieu-nai', [DonHangController::class, 'submitKhieuNai'])->name('donhang.khieunai.submit');
    // 

    Route::resource('dashboard', DashboardController::class)->only(['index', 'show']);

    // Route::resource('checkout', CheckoutController::class)->only(['show']);
});
// CLIENT - yêu cầu hoàn trả
Route::post('/don-hang/{id}/yeu-cau-hoan-tra', [\App\Http\Controllers\HoanTraDonHangController::class, 'yeuCauHoanTra'])->name('hoantra.yeuCau');

// ADMIN - xử lý hoàn tiền
// Route::post('/admin/hoan-tra/{id}/hoan-tien', [\App\Http\Controllers\DonHangController::class, 'hoanTien'])->name('admin.hoantra.hoanTien');
Route::post('/admin/hoan-tra/hoan-tien/{id}', [HoanTraDonHangController::class, 'hoanTien'])
    ->name('admin.hoantra.hoanTien.post');

Route::post('/admin/hoantra/{id}/tuChoi', [\App\Http\Controllers\HoanTraDonHangController::class, 'tuChoi'])->name('admin.hoantra.tuChoi');


// ==================== CART & CHECKOUT ====================
Route::resource('cart', CartController::class)->except(['update']);
Route::put('/cart/update-all', [CartController::class, 'updateAll'])->name('cart.update_all');
Route::delete('/cart-clear', [CartController::class, 'clear'])->name('cart.clear');
// Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');

// ==================== SEARCH ====================
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/autocomplete', [SearchController::class, 'autocomplete'])->name('search.autocomplete');
// Route::post('/checkout/apply-discount', [CheckoutController::class, 'applyDiscount'])->name('checkout.applyDiscount');
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
//hiển thị vouchers phía khách hàng, danh sách voucher khả dụng cho giỏ hiện tại 
Route::get('/vouchers/applicable', [\App\Http\Controllers\MaGiamGiaController::class, 'applicable'])->name('vouchers.applicable');
Route::post('/checkout/apply-discount', [CheckoutController::class, 'applyDiscount'])->name('checkout.applyDiscount');
Route::post('/checkout/remove-discount', [CheckoutController::class, 'removeDiscount'])->name('checkout.removeDiscount');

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




Route::get('/api/phuong-xa/{ma_tinh}', [DiaChiController::class, 'layPhuongXa']);
Route::get('/client/dia-chi/them', [DiaChiController::class, 'formDiaChi'])->name('client.diachi.form');

// routes/web.php
Route::get('/admin/api/system-status', function () {
    return response()->json(['status' => 'ok']);
});
// Route::get('/test-auth', function () {
//     return auth()->check() ? 'Đã login: ' . auth()->user()->id : 'Chưa login';
// });

// chat bot 
Route::get('/chatbot', function () {
    return view('chat');
});

Route::post('/chatbot', function (Request $request) {
    $response = Http::post('http://localhost:3000/chat', [
        'message' => $request->input('message'),
    ]);

    $data = $response->json();

    return response()->json([
        'content' => $data['reply'] ?? "⚠️ Bot chưa trả lời."
    ]);
});


// chatbot realtime 
