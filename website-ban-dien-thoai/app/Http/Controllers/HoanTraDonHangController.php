<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use App\Models\HoanTraDonHang;
use App\Models\TinhThanh; // ✅ THÊM
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Events\TrangThaiDonHangUpdated; // ✅ THÊM SỰ KIỆN

class HoanTraDonHangController extends Controller
{
    /**
     * ✅ Hiển thị form yêu cầu hoàn trả
     */

    /**
     * CLIENT gửi yêu cầu hoàn trả
     */
    public function yeuCauHoanTra(Request $request, $donHangId)
    {
        $request->validate([
            'ly_do' => 'required|string|max:1000',
            'loai_hoan_tien' => 'required|string|in:wallet,bank,cash',
            'phuong_thuc_hoan' => 'nullable|string|max:50',
            'stk_nguoi_nhan' => 'nullable|string|max:50',
            'ten_chu_tai_khoan' => 'nullable|string|max:100',
            'hinh_anh_minh_chung.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $donHang = DonHang::where('user_id', Auth::id())
            ->where('id', $donHangId)
            ->where('trang_thai', 'completed')
            ->firstOrFail();

        if ($donHang->hoanTra) {
            return back()->with('error', 'Bạn đã gửi yêu cầu hoàn trả trước đó cho đơn hàng này.');
        }

        $phuongThucHoan = null;
        $stkNguoiNhan = null;
        $tenChuTaiKhoan = null;

        if ($request->loai_hoan_tien === 'wallet' || $request->loai_hoan_tien === 'bank') {
            $phuongThucHoan = $request->phuong_thuc_hoan;
            $stkNguoiNhan = $request->stk_nguoi_nhan;

            if ($request->loai_hoan_tien === 'bank') {
                $tenChuTaiKhoan = $request->ten_chu_tai_khoan;
            }

            if (empty($phuongThucHoan) || empty($stkNguoiNhan)) {
                return back()->withInput()->with('error', 'Vui lòng cung cấp đầy đủ thông tin phương thức hoàn tiền (ví/ngân hàng).');
            }
            if ($request->loai_hoan_tien === 'bank' && empty($tenChuTaiKhoan)) {
                return back()->withInput()->with('error', 'Vui lòng nhập tên chủ tài khoản ngân hàng.');
            }
        } elseif ($request->loai_hoan_tien === 'cash') {
            $phuongThucHoan = 'Tiền mặt';
            $stkNguoiNhan = null;
            $tenChuTaiKhoan = null;
        }

        $imagePaths = [];
        if ($request->hasFile('hinh_anh_minh_chung')) {
            foreach ($request->file('hinh_anh_minh_chung') as $image) {
                $path = $image->store('refund_proofs', 'public');
                $imagePaths[] = $path;
            }
        }

        HoanTraDonHang::create([
            'don_hang_id' => $donHang->id,
            'user_id' => Auth::id(),
            'ly_do' => $request->ly_do,
            'trang_thai' => 'cho_xu_ly',
            'loai_hoan_tien' => $request->loai_hoan_tien,
            'phuong_thuc_hoan' => $phuongThucHoan,
            'stk_nguoi_nhan' => $stkNguoiNhan,
            'ten_chu_tai_khoan' => $tenChuTaiKhoan,
            'hinh_anh_minh_chung' => json_encode($imagePaths),
            'ngay_yeu_cau' => now(),
        ]);
        // Gửi sự kiện cập nhật trạng thái đơn hàng
        event(new TrangThaiDonHangUpdated($donHang));

        return back()->with('success', 'Đã gửi yêu cầu hoàn trả. Vui lòng chờ xác nhận từ quản trị viên.');
    }

    /**
     * Quản trị viên từ chối yêu cầu hoàn trả
     */
    public function tuChoi(Request $request, $id)
    {
        $donHang = DonHang::with('hoanTra')->findOrFail($id);

        if (!$donHang->hoanTra || $donHang->hoanTra->trang_thai !== 'cho_xu_ly') {
            return back()->with('error', 'Không thể từ chối đơn hàng này. Yêu cầu không hợp lệ hoặc đã xử lý.');
        }

        $request->validate([
            'ly_do_tu_choi' => 'required|string|min:5|max:1000'
        ]);

        $donHang->hoanTra->update([
            'trang_thai' => 'tu_choi',
            'ly_do_tu_choi' => $request->ly_do_tu_choi,
            'ngay_cap_nhat' => now(),
        ]);
        // Cập nhật sự kiện
        event(new TrangThaiDonHangUpdated($donHang));
        return back()->with('success', 'Đã từ chối hoàn tiền đơn hàng.');
    }

    /**
     * Quản trị viên xử lý hoàn tiền thành công
     */
    public function hoanTien(Request $request)
    {
        // Lấy thông tin đơn hàng và yêu cầu hoàn trả
        $donHang = DonHang::with('hoanTra')->findOrFail($request->don_hang_id);

        // Xác định phương thức hoàn trả để đặt luật validation phù hợp
        $isCashRefund = ($donHang->hoanTra && $donHang->hoanTra->phuong_thuc_hoan === 'tiền mặt');

        $rules = [
            'don_hang_id' => 'required|exists:don_hang,id',
            'nguoi_hoan_id' => 'required|exists:users,id',
            'thoi_gian_hoan' => 'nullable|date',
            'hinh_anh_bill' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];

        // Thêm validation cho địa chỉ nếu là hoàn tiền mặt
        if ($isCashRefund) {
            $rules['so_nha_hoan_tra'] = 'required|string|max:255';
            // SỬA TÊN BẢNG TẠI ĐÂY: 'tinh' thành 'tinh_thanh'
            $rules['tinh_id_hoan_tra'] = 'required|exists:tinh_thanh,id';
            // Đảm bảo tên bảng là 'phuong_xa' nếu đúng
            $rules['phuong_xa_id_hoan_tra'] = 'required|exists:phuong_xa,id';
        } else {
            // Nếu không phải tiền mặt, đảm bảo các trường địa chỉ không được gửi hoặc rỗng
            $rules['so_nha_hoan_tra'] = 'nullable|string|max:255';
            $rules['tinh_id_hoan_tra'] = 'nullable|exists:tinh_thanh,id'; // Cập nhật cả ở đây
            $rules['phuong_xa_id_hoan_tra'] = 'nullable|exists:phuong_xa,id';
        }

        $request->validate($rules);

        if (!$donHang->hoanTra || $donHang->hoanTra->trang_thai !== 'cho_xu_ly') {
            return back()->with('error', 'Không thể hoàn tiền. Yêu cầu không hợp lệ hoặc đã xử lý.');
        }

        $imageBillPath = null;
        if ($request->hasFile('hinh_anh_bill')) {
            $imageBillPath = $request->file('hinh_anh_bill')->store('refund_bills', 'public');
        }

        // Cập nhật trạng thái đơn hàng
        $donHang->update([
            'trang_thai' => 'refunded',
            'ngay_hoan_tien' => $request->thoi_gian_hoan ?? now(),
        ]);

        // Dữ liệu chung để cập nhật HoanTra
        $hoanTraData = [
            'trang_thai' => 'da_hoan_tra',
            'ngay_hoan_tra' => $request->thoi_gian_hoan ?? now(),
            'nguoi_hoan_id' => $request->nguoi_hoan_id,
            'ngay_cap_nhat' => now(),
            'hinh_anh_bill' => $imageBillPath,
        ];

        // Thêm thông tin địa chỉ nếu là hoàn tiền mặt
        if ($isCashRefund) {
            $hoanTraData['so_nha_hoan_tra'] = $request->so_nha_hoan_tra;
            $hoanTraData['tinh_id_hoan_tra'] = $request->tinh_id_hoan_tra;
            $hoanTraData['phuong_xa_id_hoan_tra'] = $request->phuong_xa_id_hoan_tra;
        } else {
            // Đảm bảo các trường địa chỉ được đặt thành NULL nếu không phải hoàn tiền mặt
            $hoanTraData['so_nha_hoan_tra'] = null;
            $hoanTraData['tinh_id_hoan_tra'] = null;
            $hoanTraData['phuong_xa_id_hoan_tra'] = null;
        }


        $donHang->hoanTra()->update($hoanTraData);
        event(new TrangThaiDonHangUpdated($donHang));

        return back()->with('success', 'Đã xử lý hoàn tiền thành công.');
    }
}
