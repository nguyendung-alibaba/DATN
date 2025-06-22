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
        $product = SanPham::findOrFail($request->product_id); // Nếu đã đặt primaryKey = product_id thì sẽ ok

        $productId = $product->product_id; // Dùng thống nhất
        $variantId = $request->variant_id;

        // Kiểm tra biến thể nếu có
        $donGia = $product->gia_ban;

        if ($variantId) {
            $variant = Variant::where('id', $variantId)
                ->where('product_id', $productId)
                ->first();

            if (!$variant) {
                return back()->withErrors(['variant_id' => 'Biến thể không hợp lệ.']);
            }

            $donGia = $variant->gia_ban ?? $donGia;
        }

        // Kiểm tra sản phẩm đã có trong giỏ chưa
        $item = ChiTietGioHang::where('cart_id', $cart->cart_id)
            ->where('product_id', $productId)
            ->where('variant_id', $variantId)
            ->first();

        if ($item) {
            $item->so_luong += $request->quantity;
            $item->updated_at = now();
            $item->save();
        } else {
            $cart->chiTietGioHang()->create([
                'product_id' => $productId,
                'variant_id' => $variantId,
                'so_luong'   => $request->quantity,
                'don_gia'    => $donGia,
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
    /**
     * Cập nhật số lượng hàng loạt trong giỏ hàng
     */
    public function updateAll(Request $request)
    {
        $request->validate([
            'quantities' => 'required|array',
            'quantities.*' => 'required|integer|min:1',
        ]);

        $cart = $this->getOrCreateCart();

        foreach ($request->quantities as $cartItemId => $quantity) {
            $item = ChiTietGioHang::where('cart_id', $cart->cart_id)
                ->where('cart_item_id', $cartItemId)
                ->first();

            if ($item) {
                $item->so_luong = $quantity;
                $item->updated_at = now();
                $item->save();
            }
        }

        return redirect()->route('cart.index')->with('success', 'Đã cập nhật giỏ hàng thành công!');
    }
}
