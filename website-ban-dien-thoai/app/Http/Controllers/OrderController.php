<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DonHang;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    const PAGINATE_COUNT = 10;

    public function index()
    {
        $orders = DonHang::with('user', 'chiTiet', 'voucher')->paginate(self::PAGINATE_COUNT);
        return view('admin.donhang.index', compact('orders'));
    }


    public function show($id)
    {
        $order = DonHang::with('user', 'chiTiet', 'voucher')->findOrFail($id);
        return view('admin.donhang.show', compact('order'));
    }

    public function edit($id)
    {
        $order = DonHang::with('user', 'chiTiet', 'voucher')->findOrFail($id);
        return view('admin.donhang.edit', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'ten_nguoi_nhan' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'so_dien_thoai' => 'nullable|string|max:20',
            'dia_chi' => 'nullable|string|max:500',
            'ghi_chu' => 'nullable|string|max:500',
            'tong_tien' => 'nullable|numeric|min:0',
            'giam_gia' => 'nullable|numeric|min:0',
            'thanh_toan' => 'nullable|numeric|min:0',
            'phuong_thuc_thanh_toan' => 'nullable|in:cod,vnpay,bank,credit_card',
            'trang_thai' => 'required|in:pending,confirmed,processing,shipping,delivered,completed,cancelled,failed',
            'ma_giam_gia' => 'nullable|string|max:50',
            'ngay_xac_nhan' => 'nullable|date',
            'ngay_giao_hang' => 'nullable|date',
            'ngay_hoan_thanh' => 'nullable|date',
        ]);

        $order = DonHang::findOrFail($id);
        
        // Chỉ update các trường được gửi trong request
        $updateData = $request->only([
            'ten_nguoi_nhan',
            'email', 
            'so_dien_thoai',
            'dia_chi',
            'ghi_chu',
            'tong_tien',
            'giam_gia', 
            'thanh_toan',
            'phuong_thuc_thanh_toan',
            'trang_thai',
            'ma_giam_gia',
            'ngay_xac_nhan',
            'ngay_giao_hang', 
            'ngay_hoan_thanh'
        ]);

        // Loại bỏ các giá trị null để không ghi đè dữ liệu hiện tại
        $updateData = array_filter($updateData, function($value) {
            return $value !== null;
        });

        $order->update($updateData);
        
        return redirect()->route('donhang.index')->with('success', 'Đơn hàng đã được cập nhật thành công');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'trang_thai' => 'required|in:pending,confirmed,processing,shipping,delivered,completed,cancelled,failed',
            'ghi_chu' => 'nullable|string|max:500',
        ]);

        $order = DonHang::findOrFail($id);
        $order->update([
            'trang_thai' => $request->trang_thai,
            'ghi_chu' => $request->ghi_chu,
        ]);
        
        return redirect()->route('donhang.index')->with('success', 'Đơn hàng đã được cập nhật thành công');
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $order = DonHang::findOrFail($id);
            $order->chiTiet()->delete();
            $order->delete();
            DB::commit();
            return redirect()->route('donhang.index')->with('success', 'Đơn hàng đã được xóa thành công');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->route('donhang.index')->with('error', 'Đơn hàng không tồn tại');
        }
    }
}
