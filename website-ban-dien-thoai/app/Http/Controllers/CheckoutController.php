<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MaGiamGia;
use App\Models\GioHang;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function show()
    {
        Carbon::setLocale('vi'); // Đặt locale tiếng Việt

        $user = Auth::user();

        $gioHang = GioHang::with('chiTiet.sanPham')->where(function ($q) use ($user) {
            $q->when($user, fn($q) => $q->where('user_id', $user->id))
                ->when(!$user, fn($q) => $q->where('session_id', session()->getId()));
        })->first();

        $tongTien = $gioHang?->chiTiet->sum(fn($ct) => $ct->so_luong * $ct->don_gia) ?? 0;

        // Nếu giỏ hàng trống thì xóa mã giảm giá
        if ($tongTien <= 0) {
            session()->forget(['discount_code', 'discount_amount', 'voucher_id']);
        }

        $giamGia = session('discount_amount', 0);
        $discountCode = session('discount_code', null);
        $thanhToan = $tongTien - $giamGia;

        // Lấy thông tin mã giảm giá nếu đang áp dụng
        $voucher = $discountCode ? MaGiamGia::where('ma_code', $discountCode)->first() : null;

        return view('client.checkout', compact(
            'tongTien',
            'giamGia',
            'discountCode',
            'thanhToan',
            'gioHang',
            'voucher'
        ));
    }

    public function applyDiscount(Request $request)
    {
        $request->validate([
            'discount_code' => 'required|string'
        ]);

        $user = Auth::user();

        $gioHang = GioHang::with('chiTiet')->where(function ($q) use ($user) {
            $q->when($user, fn($q) => $q->where('user_id', $user->id))
                ->when(!$user, fn($q) => $q->where('session_id', session()->getId()));
        })->first();

        $tongTien = $gioHang?->chiTiet->sum(fn($ct) => $ct->so_luong * $ct->don_gia) ?? 0;

        if ($tongTien <= 0) {
            session()->forget(['discount_code', 'discount_amount', 'voucher_id']);
            return back()->withErrors(['discount_code' => 'Giỏ hàng của bạn đang trống.']);
        }

        $voucher = MaGiamGia::where('ma_code', $request->discount_code)->first();

        if (!$voucher) {
            return back()->withErrors(['discount_code' => 'Mã giảm giá không tồn tại.']);
        }

        if (session('discount_code') === $voucher->ma_code) {
            return back()->with('discount_success', 'Mã đã được áp dụng trước đó.');
        }

        if (!$voucher->isValid($tongTien)) {
            return back()->withErrors(['discount_code' => $voucher->getInvalidReason($tongTien)]);
        }

        $giamGia = $voucher->getDiscountAmount($tongTien);

        session([
            'discount_code' => $voucher->ma_code,
            'discount_amount' => $giamGia,
            'voucher_id' => $voucher->voucher_id,
        ]);

        return back()->with('discount_success', 'Áp mã giảm giá thành công!');
    }

    public function removeDiscount()
    {
        session()->forget(['discount_code', 'discount_amount', 'voucher_id']);
        return back()->with('discount_success', 'Đã hủy mã giảm giá.');
    }
    public function paymentForm()
    {
        $user = Auth::user();
        $gioHang = GioHang::with('chiTiet.sanPham')->where(function ($q) use ($user) {
            $q->when($user, fn($q) => $q->where('user_id', $user->id))
                ->when(!$user, fn($q) => $q->where('session_id', session()->getId()));
        })->first();

        if (!$gioHang || $gioHang->chiTiet->isEmpty()) {
            return redirect()->route('checkout.index')->withErrors(['checkout' => 'Giỏ hàng của bạn đang trống.']);
        }

        $tongTien = $gioHang->chiTiet->sum(fn($ct) => $ct->so_luong * $ct->don_gia);
        $giamGia = session('discount_amount', 0);
        $thanhToan = $tongTien - $giamGia;

        return view('client.payment', compact('gioHang', 'tongTien', 'giamGia', 'thanhToan'));
    }

    public function processPayment(Request $request)
    {
        $request->validate([
            'ten_nguoi_nhan' => 'required|string|max:255',
            'dia_chi' => 'required|string',
            'so_dien_thoai' => 'required|string',
            'phuong_thuc' => 'required|in:cod,bank',
        ]);

        DB::beginTransaction();
        try {
            // Lưu đơn hàng
            $user = Auth::user();
            $gioHang = GioHang::with('chiTiet')->where('user_id', $user->id)->first();

            if (!$gioHang || $gioHang->chiTiet->isEmpty()) {
                return back()->withErrors(['checkout' => 'Giỏ hàng rỗng!']);
            }

            // Tính toán
            $tongTien = $gioHang->chiTiet->sum(fn($ct) => $ct->so_luong * $ct->don_gia);
            $giamGia = session('discount_amount', 0);
            $thanhToan = $tongTien - $giamGia;

            // TODO: tạo bản ghi trong bảng DonHang & DonHangChiTiet (tùy cấu trúc của bạn)

            // Xóa giỏ hàng
            $gioHang->chiTiet()->delete();
            $gioHang->delete();

            // Xóa mã giảm giá
            session()->forget(['discount_code', 'discount_amount', 'voucher_id']);

            DB::commit();
            return redirect()->route('home')->with('success', 'Đặt hàng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['checkout' => 'Lỗi khi xử lý đơn hàng.']);
        }
    }
}
