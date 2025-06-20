<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\GioHang;
use App\Models\ChiTietGioHang;
use App\Models\SanPham;
use App\Models\Variant;

class CartController extends Controller
{
    /**
     * Lấy hoặc tạo giỏ hàng cho user hoặc khách
     */
    protected function getOrCreateCart()
    {
        $userId = Auth::id();
        $sessionId = session()->getId();

        return GioHang::firstOrCreate([
            'user_id'    => $userId,
            'session_id' => $userId ? null : $sessionId,
        ]);
    }

    /**
     * Hiển thị giỏ hàng
     */
    public function index(Request $request)
    {
        // dd($request->all());
        $cart = $this->getOrCreateCart();
        $items = ChiTietGioHang::where('cart_id', $cart->cart_id)
            ->with(['product', 'variant'])
            ->get();

        $tong_tien = $items->sum(function ($item) {
            return $item->don_gia * $item->so_luong;
        });

        return view('client.cart.index', compact('items', 'tong_tien'));
    }

    /**
     * Thêm sản phẩm vào giỏ
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:san_pham,product_id',
            'variant_id' => 'nullable|exists:variants,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $cart = $this->getOrCreateCart();
        $product = SanPham::findOrFail($request->product_id);
        $variantId = $request->variant_id;

        // Kiểm tra biến thể nếu có
        if ($variantId) {
            $variant = Variant::where('id', $variantId)
                ->where('product_id', $product->id)
                ->first();

            if (!$variant) {
                return back()->withErrors(['variant_id' => 'Biến thể không hợp lệ.']);
            }
        }

        // Kiểm tra xem đã có sản phẩm trong giỏ chưa
        $item = ChiTietGioHang::where('cart_id', $cart->cart_id)
            ->where('product_id', $product->id)
            ->where('variant_id', $variantId)
            ->first();

        if ($item) {
            $item->so_luong += $request->quantity;
            $item->updated_at = now();
            $item->save();
        } else {
            $cart->chiTietGioHang()->create([ // Thay thế ChiTietGioHang::create
                'product_id' => $product->product_id,
                'variant_id' => $variantId,
                'so_luong'   => $request->quantity,
                'don_gia'    => $product->gia_ban ?? 0,
                'status'     => 'active',
                'selected'   => true,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Đã thêm sản phẩm vào giỏ hàng!');
    }

    /**
     * Cập nhật số lượng sản phẩm trong giỏ
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'so_luong' => 'required|integer|min:1',
        ]);

        $cart = $this->getOrCreateCart();
        $item = ChiTietGioHang::where('cart_id', $cart->cart_id)
            ->where('cart_item_id', $id)
            ->firstOrFail();

        $item->so_luong = $request->so_luong;
        $item->updated_at = now();
        $item->save();

        return redirect()->route('cart.index')->with('success', 'Cập nhật số lượng thành công!');
    }

    /**
     * Xóa sản phẩm khỏi giỏ
     */
    public function destroy($id)
    {
        $cart = $this->getOrCreateCart();
        $item = ChiTietGioHang::where('cart_id', $cart->cart_id)
            ->where('cart_item_id', $id)
            ->firstOrFail();

        $item->delete();

        return redirect()->route('cart.index')->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
    }

    /**
     * Xóa toàn bộ giỏ hàng
     */
    public function clear()
    {
        $cart = $this->getOrCreateCart();
        ChiTietGioHang::where('cart_id', $cart->cart_id)->delete();

        return redirect()->route('cart.index')->with('success', 'Đã xóa toàn bộ giỏ hàng!');
    }
}
