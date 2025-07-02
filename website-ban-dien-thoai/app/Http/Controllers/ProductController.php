<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SanPham;
use App\Models\Variant;
use App\Models\Color;
use App\Models\Size;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function index()
    {
        $datas = SanPham::with('images')->get(); // Load kèm ảnh phụ
        $products = [];

        foreach ($datas as $data) {
            $badge = null;
            if ($data->gia_goc && $data->gia_goc > $data->gia_ban) {
                $badge = 'Sale';
            }

            // Lấy tất cả ảnh (ảnh chính + ảnh phụ)
            $images = [$data->image]; // Ảnh chính
            if ($data->images && $data->images->count() > 0) {
                foreach ($data->images as $img) {
                    $images[] = $img->image_path;
                }
            }

            $products[] = [
                'id' => $data->product_id,
                'name' => $data->ten_san_pham,
                'price' => $data->gia_ban,
                'original_price' => $data->gia_goc,
                'image' => $data->image, // Ảnh chính 
                'images' => $images, // Tất cả ảnh
                'slug' => $data->slug,
                'category_id' => $data->danh_muc_san_pham,
                'brand_id' => $data->thuongHieu,
                'rating' => round(rand(35, 50) / 10, 1),
                'reviews' => rand(100, 1000),
                'features' => ['Màn hình OLED', 'Camera 48MP', 'Thiết kế cao cấp'],
                'badge' => $badge,
                'description' => $data->mo_ta_chi_tiet ?? 'Chưa có mô tả chi tiết cho sản phẩm này.',
                'price_after_discount' => $data->gia_ban,
                'discount' => ($data->gia_goc && $data->gia_goc > $data->gia_ban) ? round((($data->gia_goc - $data->gia_ban) / $data->gia_goc) * 100) : 0,
            ];
        }

        $featuredProducts = array_slice($products, 0, 4);
        return view('client.sanpham.home', compact('products', 'featuredProducts'));
    }

    public function show($slug)
    {
        $sanPham = SanPham::with(['variants.color', 'variants.size', 'images'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Lấy tất cả ảnh (ảnh chính + ảnh phụ)
        $images = [$sanPham->image]; // Ảnh chính
        if ($sanPham->images && $sanPham->images->count() > 0) {
            foreach ($sanPham->images as $img) {
                $images[] = $img->image_path;
            }
        }

        $product = [
            'product_id' => $sanPham->product_id,
            'name' => $sanPham->ten_san_pham,
            'image' => $sanPham->image, // Ảnh chính
            'images' => $images, // Tất cả ảnh
            'rating' => round(rand(35, 50) / 10, 1),
            'price_after_discount' => $sanPham->gia_ban,
            'original_price' => $sanPham->gia_goc,
            'discount' => ($sanPham->gia_goc && $sanPham->gia_goc > $sanPham->gia_ban) ? round(abs($sanPham->gia_goc - $sanPham->gia_ban) / $sanPham->gia_goc * 100) : 0,
            'description' => $sanPham->mo_ta_chi_tiet ?? 'Chưa có mô tả chi tiết cho sản phẩm này.',
            'variants' => $sanPham->variants,
        ];

        $relatedProducts = SanPham::with('images')
            ->where('category_id', $sanPham->danh_muc_san_pham)
            ->where('product_id', '!=', $sanPham->product_id)
            ->limit(4)
            ->get();

        $transformedRelatedProducts = [];
        foreach ($relatedProducts as $data) {
            $badge = null;
            if ($data->gia_goc && $data->gia_goc > $data->gia_ban) {
                $badge = 'Sale';
            }

            // Lấy tất cả ảnh cho sản phẩm liên quan
            $relatedImages = [$data->image]; // Ảnh chính
            if ($data->images && $data->images->count() > 0) {
                foreach ($data->images as $img) {
                    $relatedImages[] = $img->image_path;
                }
            }

            $transformedRelatedProducts[] = [
                'id' => $data->product_id,
                'name' => $data->ten_san_pham,
                'price' => $data->gia_ban,
                'original_price' => $data->gia_goc,
                'image' => $data->image, // Ảnh chính
                'images' => $relatedImages, // Tất cả ảnh
                'slug' => $data->slug,
                'category_id' => $data->danh_muc_san_pham,
                'brand_id' => $data->thuongHieu,
                'rating' => round(rand(35, 50) / 10, 1),
                'reviews' => rand(100, 1000),
                'features' => ['Màn hình OLED', 'Camera 48MP', 'Thiết kế cao cấp'],
                'badge' => $badge,
            ];
        }

        return view('client.sanpham.show', compact('product', 'transformedRelatedProducts'));
    }

    /**
     * Thêm sản phẩm vào giỏ hàng với validate chặt chẽ
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:san_pham,product_id'],
            'variant_id' => [
                'required',
                Rule::exists('variants', 'id')->where(function ($query) use ($request) {
                    $query->where('product_id', $request->product_id);
                }),
            ],
            'quantity' => 'required|integer|min:1',
        ]);

        // Kiểm tra sản phẩm có hoạt động không (nếu có cột trạng thái)
        $sanPham = SanPham::where('product_id', $request->product_id)->first();
        if (!$sanPham || $sanPham->trang_thai == 0) {
            Log::warning('Cố gắng thêm sản phẩm không hợp lệ', ['product_id' => $request->product_id]);
            return back()->withErrors(['product_id' => 'Sản phẩm đã ngừng kinh doanh.'])->withInput();
        }

        // Kiểm tra biến thể hợp lệ
        $variant = Variant::where('id', $request->variant_id)
            ->where('product_id', $request->product_id)
            ->first();

        if (!$variant || $variant->trang_thai == 0) {
            Log::warning('Cố gắng chọn biến thể sai hoặc đã tắt', [
                'variant_id' => $request->variant_id,
                'product_id' => $request->product_id,
            ]);
            return back()->withErrors(['variant_id' => 'Biến thể không hợp lệ hoặc đã bị tắt.'])->withInput();
        }

        // Kiểm tra tồn kho
        if ($variant->so_luong < $request->quantity) {
            return back()->withErrors(['quantity' => 'Không đủ số lượng tồn kho.'])->withInput();
        }

        // ✅ Tại đây, bạn có thể thêm sản phẩm vào giỏ (session hoặc DB)
        // Ví dụ với session:
        // session()->push('cart', [...]);

        return redirect()->route('cart.index')->with('success', 'Sản phẩm đã được thêm vào giỏ hàng.');
    }
}
