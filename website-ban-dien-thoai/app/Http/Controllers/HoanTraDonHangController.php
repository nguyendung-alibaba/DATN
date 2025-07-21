<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use App\Models\HoanTraDonHang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HoanTraDonHangController extends Controller
{
    // CLIENT gửi yêu cầu hoàn trả
    // HoanTraDonHangController.php
    public function yeuCauHoanTra(Request $request, $donHangId)
    {
        $request->validate([
            'ly_do' => 'required|string|max:255',
            'phuong_thuc_hoan' => 'nullable|string|max:50',
            'stk_nguoi_nhan' => 'nullable|string|max:50',
        ]);

        $donHang = DonHang::where('user_id', Auth::id())
            ->where('trang_thai', 'completed') // chỉ khi đã hoàn tất mới được khiếu nại
            ->findOrFail($donHangId);

        // Nếu đã gửi rồi thì không cho gửi lại
        if ($donHang->hoanTra) {
            return back()->with('error', 'Bạn đã gửi yêu cầu hoàn trả trước đó.');
        }

        // Tạo yêu cầu hoàn trả
        HoanTraDonHang::create([
            'don_hang_id' => $donHang->id,
            'user_id' => Auth::id(),
            'ly_do' => $request->ly_do,
            'trang_thai' => 'cho_xu_ly',
            'phuong_thuc_hoan' => $request->phuong_thuc_hoan,
            'stk_nguoi_nhan' => $request->stk_nguoi_nhan,
            'ngay_yeu_cau' => now(),
        ]);

        return back()->with('success', 'Đã gửi yêu cầu hoàn trả. Vui lòng chờ xác nhận từ quản trị viên.');
    }
    public function tuChoi(Request $request, $id)
    {
        $donHang = DonHang::with('hoanTra')->findOrFail($id);

        if (!$donHang->hoanTra || $donHang->hoanTra->trang_thai !== 'cho_xu_ly') {
            return back()->with('error', 'Không thể từ chối đơn hàng này.');
        }

        $request->validate([
            'ly_do_tu_choi' => 'required|string|min:5'
        ]);

        $donHang->hoanTra->update([
            'trang_thai' => 'tu_choi',
            'ly_do_tu_choi' => $request->ly_do_tu_choi
        ]);

        return back()->with('success', 'Đã từ chối hoàn tiền đơn hàng.');
    }
    public function hoanTien(Request $request)
    {
        $request->validate([
            'don_hang_id' => 'required|exists:don_hang,id',
            'nguoi_hoan_id' => 'required|exists:users,id',
            'thoi_gian_hoan' => 'nullable|date',
        ]);

        $donHang = DonHang::with('hoanTra')->findOrFail($request->don_hang_id);

        if (!$donHang->hoanTra || $donHang->hoanTra->trang_thai !== 'cho_xu_ly') {
            return back()->with('error', 'Không thể hoàn tiền. Yêu cầu không hợp lệ hoặc đã xử lý.');
        }

        $donHang->update([
            'trang_thai' => 'failed',
            'ngay_hoan_tien' => $request->thoi_gian_hoan ?? now(),
        ]);

        $donHang->hoanTra()->update([
            'trang_thai' => 'da_hoan_tra',
            'ngay_hoan_tra' => $request->thoi_gian_hoan ?? now(),
            'nguoi_hoan_id' => $request->nguoi_hoan_id,
        ]);

        return back()->with('success', 'Đã xử lý hoàn tiền thành công.');
    }
}
