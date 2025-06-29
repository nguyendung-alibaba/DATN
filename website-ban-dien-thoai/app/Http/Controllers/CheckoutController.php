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
    protected function layGioHang()
    {
        $user = Auth::user();
        return GioHang::with('chiTiet.sanPham')->where(function ($q) use ($user) {
            $q->when($user, fn($q) => $q->where('user_id', $user->id))
              ->when(!$user, fn($q) => $q->where('session_id', session()->getId()));
        })->first();
    }

    public function show()
    {
        $gioHang = $this->layGioHang();
        $tongTien = $gioHang?->chiTiet->sum(fn($ct) => $ct->so_luong * $ct->don_gia) ?? 0;

        $discountCode = session('discount_code');
        $voucher = $discountCode ? MaGiamGia::where('ma_code', $discountCode)->first() : null;
        $giamGia = 0;

        if (!$voucher || !$voucher->isValid($tongTien)) {
            session()->forget(['discount_code', 'discount_amount', 'voucher_id']);
        } else {
            $giamGia = $voucher->getDiscountAmount($tongTien);
            session(['discount_amount' => $giamGia]);
        }

        $thanhToan = $tongTien - $giamGia;

        return view('client.checkout', compact('gioHang', 'tongTien', 'giamGia', 'discountCode', 'thanhToan', 'voucher'));
    }

    public function applyDiscount(Request $request)
    {
        $request->validate([
            'discount_code' => 'required|string'
        ]);

        $gioHang = $this->layGioHang();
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
        $gioHang = $this->layGioHang();

        if (!$gioHang || $gioHang->chiTiet->isEmpty()) {
            return redirect()->route('checkout.index')->withErrors(['checkout' => 'Giỏ hàng của bạn đang trống.']);
        }

        $tongTien = $gioHang->chiTiet->sum(fn($ct) => $ct->so_luong * $ct->don_gia);
        $giamGia = 0;
        $voucher = null;

        if (session('discount_code')) {
            $voucher = MaGiamGia::where('ma_code', session('discount_code'))->first();
            if ($voucher && $voucher->isValid($tongTien)) {
                $giamGia = $voucher->getDiscountAmount($tongTien);
                session(['discount_amount' => $giamGia]);
            } else {
                session()->forget(['discount_code', 'discount_amount', 'voucher_id']);
            }
        }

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
            $user = Auth::user();
            $gioHang = $this->layGioHang();

            if (!$gioHang || $gioHang->chiTiet->isEmpty()) {
                return back()->withErrors(['checkout' => 'Giỏ hàng rỗng!']);
            }

            $tongTien = $gioHang->chiTiet->sum(fn($ct) => $ct->so_luong * $ct->don_gia);
            $giamGia = session('discount_amount', 0);
            $thanhToan = $tongTien - $giamGia;

            // TODO: Lưu vào bảng DonHang và DonHangChiTiet

            // Cập nhật số lượng mã đã dùng
            if (session('voucher_id')) {
                $voucher = MaGiamGia::find(session('voucher_id'));
                if ($voucher) {
                    $voucher->increment('so_luong_da_dung');
                }
            }

            // Xóa giỏ hàng
            $gioHang->chiTiet()->delete();
            $gioHang->delete();

            // Xóa session mã giảm giá
            session()->forget(['discount_code', 'discount_amount', 'voucher_id']);

            DB::commit();
            return redirect()->route('home')->with('success', 'Đặt hàng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['checkout' => 'Lỗi khi xử lý đơn hàng.']);
        }
    }
}