<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // Hiển thị giao diện thanh toán + truyền dữ liệu sản phẩm
    public function show()
    {
        $products = DB::table('san_pham')->where('trang_thai', 'active')->get();

        return view('client.checkout', compact('products'));
    }

    // Lưu đơn hàng
    public function store(Request $request)
    {
        $request->validate([
            'ten_khach_hang' => 'required',
            'so_dien_thoai' => 'required',
            'dia_chi' => 'required',
        ]);

        // Tạo đơn hàng
        $order = Order::create($request->only([
            'ten_khach_hang', 'so_dien_thoai', 'dia_chi', 'ghi_chu', 'ma_giam_gia', 'tong_tien'
        ]));

        // Ghi tạm 1 sản phẩm mẫu vào chi tiết đơn hàng
        OrderDetail::create([
            'order_id' => $order->id,
            'san_pham_id' => 1,
            'so_luong' => 1,
            'don_gia' => $request->tong_tien,
        ]);

        return redirect()->route('checkout.show')->with('success', 'Đặt hàng thành công!');
    }
}