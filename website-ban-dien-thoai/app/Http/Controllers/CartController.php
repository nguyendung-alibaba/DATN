<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\GioHang;
use App\Models\ChiTietGioHang;
use App\Models\SanPham;
use App\Models\Variant;
use App\Models\Voucher;
use App\Models\Voucher;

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
        $cart = $this->getOrCreateCart();
        $items = ChiTietGioHang::where('cart_id', $cart->cart_id)
            ->with(['product', 'variant.color', 'variant.size'])
            ->get();

        $tong_tien = $items->sum(function ($item) {
            return $item->don_gia * $item->so_luong;
        });

        // ================= VOUCHER =================
        $voucher = null;
        $voucher_code = session('voucher_code');

        if ($voucher_code) {
            $voucher = Voucher::where('code', $voucher_code)
                ->where('is_active', 1)
                ->where('expired_at', '>', now())
                ->first();

            if (!$voucher) {
                // Tự động xoá nếu mã không hợp lệ hoặc hết hạn
                session()->forget('voucher_code');
            }
        }

        // ================= GIẢM GIÁ =================
        // nếu có voucher hợp lệ tính lại giá tiền 
        if ($voucher) {
            $giam_phan_tram = $voucher->discount; // ví dụ 30%
            $tien_sau_giam = round($tong_tien * (1 - $giam_phan_tram / 100));
        } else {
            $tien_sau_giam = $tong_tien;
        }

        return view('client.cart.index', compact('items', 'tong_tien', 'tien_sau_giam', 'voucher'));
        // ================= VOUCHER =================
        $voucher = null;
        $voucher_code = session('voucher_code');

        if ($voucher_code) {
            $voucher = Voucher::where('code', $voucher_code)
                ->where('is_active', 1)
                ->where('expired_at', '>', now())
                ->first();

            if (!$voucher) {
                // Tự động xoá nếu mã không hợp lệ hoặc hết hạn
                session()->forget('voucher_code');
            }
        }

        // ================= GIẢM GIÁ =================
        // nếu có voucher hợp lệ tính lại giá tiền 
        if ($voucher) {
            $giam_phan_tram = $voucher->discount; // ví dụ 30%
            $tien_sau_giam = round($tong_tien * (1 - $giam_phan_tram / 100));
        } else {
            $tien_sau_giam = $tong_tien;
        }

        return view('client.cart.index', compact('items', 'tong_tien', 'tien_sau_giam', 'voucher'));
    }



    /**
     * Thêm sản phẩm vào giỏ
     */
    public function store(Request $request)
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:san_pham,product_id', // Kiểm tra lại tên bảng: 'san_phams' hay 'san_pham'?
            'variant_id' => 'nullable|exists:variants,id', // 'nullable' cho phép variant_id là null nếu không có biến thể
            'quantity'   => 'required|integer|min:1',
        ]);

        $cart = $this->getOrCreateCart();
        $product = SanPham::findOrFail($request->product_id);

        $productId = $product->product_id;
        // Lấy variant_id từ request. Nếu không có, nó sẽ là null.
        $variantId = $request->variant_id;

        $donGia = $product->gia_ban; // Mặc định giá sản phẩm chính

        // Nếu có variant_id được gửi lên
        if ($variantId) {
            // Tìm biến thể và kiểm tra xem nó có thuộc sản phẩm này không
            // Tải sẵn color và size ngay tại đây để có thể sử dụng nếu cần
            $variant = Variant::with(['color', 'size'])
                ->where('id', $variantId)
                ->where('product_id', $productId)
                ->first();

            if (!$variant) {
                // Nếu biến thể không tồn tại hoặc không thuộc sản phẩm này,
                // có thể báo lỗi hoặc quyết định không thêm dưới dạng biến thể.
                // Hiện tại, chúng ta sẽ báo lỗi để đảm bảo tính đúng đắn.
                return back()->withErrors(['variant_id' => 'Biến thể không hợp lệ hoặc không thuộc sản phẩm này.'])
                    ->withInput(); // Giữ lại dữ liệu đã nhập
                    ->withInput(); // Giữ lại dữ liệu đã nhập
            }
            // Lấy giá từ biến thể. Đảm bảo tên cột `price` (hoặc `gia_ban`) khớp với database của bạn.
            $donGia = $variant->price ?? $product->gia_ban;
            // Nếu bạn dùng cột 'gia_ban' trong model Variant, thì dùng:
            // $donGia = $variant->gia_ban ?? $product->gia_ban;
        }

        // Tìm mục trong giỏ hàng. QUAN TRỌNG: Tìm theo cả product_id và variant_id
        // Nếu variant_id là NULL, nó sẽ khớp với các mục không có biến thể.
        // Nếu variant_id có giá trị, nó sẽ khớp với mục có biến thể cụ thể đó.
        $item = ChiTietGioHang::where('cart_id', $cart->cart_id)
            ->where('product_id', $productId)
            ->where('variant_id', $variantId) // KHẮC PHỤC CHÍNH Ở ĐÂY: Sử dụng $variantId để tìm đúng mục
            ->first();

        if ($item) {
            $item->so_luong += $request->quantity;
            $item->updated_at = now();
            $item->save();
            $message = 'Đã cập nhật số lượng sản phẩm trong giỏ hàng!';
        } else {
            // Tạo mới ChiTietGioHang nếu chưa tồn tại
            $cart->chiTietGioHang()->create([
                'product_id' => $productId,
                'variant_id' => $variantId, // KHẮC PHỤC CHÍNH Ở ĐÂY: Đảm bảo variant_id được lưu
                'so_luong'   => $request->quantity,
                'don_gia'    => $donGia,
                'status'     => 'active',
                'selected'   => true,
            ]);
            $message = 'Đã thêm sản phẩm vào giỏ hàng!';
        }

        return redirect()->route('cart.index')->with('success', $message);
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

        // Xóa voucher khỏi session khi giỏ hàng trống
        session()->forget('voucher_code');

        // Xóa voucher khỏi session khi giỏ hàng trống
        session()->forget('voucher_code');

        return redirect()->route('cart.index')->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
    }

    /**
     * Xóa toàn bộ giỏ hàng
     */
    public function clear()
    {
        $cart = $this->getOrCreateCart();
        ChiTietGioHang::where('cart_id', $cart->cart_id)->delete();

        // Xóa voucher khỏi session khi giỏ hàng trống
        session()->forget('voucher_code');

        // Xóa voucher khỏi session khi giỏ hàng trống
        session()->forget('voucher_code');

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
    //   ================================VOUCHER===========================================
    // áp dụng voucher trong giỏ hàng
    public function applyVoucher(Request $request)
    {
        $code = $request->input('voucher_code');

        $voucher = Voucher::where('code', $code)
            ->where('is_active', 1)
            ->where('expired_at', '>', now())
            ->first();

        // if ($voucher) {
        //     session(['voucher_code' => $voucher->code]);
        //     session(['voucher_discount' => $voucher->discount]);
        //     return redirect()->route('cart.index')->with('success', 'Mã giảm giá đã được áp dụng!');
        // }

        if (!$voucher) {
            return back()->with('error', 'Mã giảm giá không hợp lệ hoặc đã hết hạn.');
        }

        // session(['voucher' => [
        //     'code' => $voucher->code,
        //     'discount' => $voucher->discount
        // ]]);

        // lưu mã vào tạm session
        session(['voucher_code' => $voucher->code]);


        return back()->with('success', 'Áp dụng mã giảm giá thành công!');
    }
    //   ================================VOUCHER===========================================
    // áp dụng voucher trong giỏ hàng
    public function applyVoucher(Request $request)
    {
        $code = $request->input('voucher_code');

        $voucher = Voucher::where('code', $code)
            ->where('is_active', 1)
            ->where('expired_at', '>', now())
            ->first();

        if (!$voucher) {
            return back()->with('error', 'Mã giảm giá không hợp lệ hoặc đã hết hạn.');
        }

        // session(['voucher' => [
        //     'code' => $voucher->code,
        //     'discount' => $voucher->discount
        // ]]);

        // lưu mã vào tạm session
        session(['voucher_code' => $voucher->code]);


        return back()->with('success', 'Áp dụng mã giảm giá thành công!');
    }
}
