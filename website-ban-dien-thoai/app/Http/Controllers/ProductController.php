<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SanPham; // Đảm bảo model SanPham được import
use App\Models\Variant; // Có thể cần nếu bạn muốn thao tác trực tiếp với Variant ở đây, nhưng không bắt buộc cho fix này
use App\Models\Color;   // Có thể cần
use App\Models\Size;    // Có thể cần

class ProductController extends Controller
{
    // ... (phương thức index giữ nguyên)
    public function index()
    {
        // Lấy tất cả dữ liệu từ model SanPham
        $datas = SanPham::all();
        $products = [];

        // Chuyển đổi dữ liệu từ SanPham thành định dạng mà view mong đợi
        foreach ($datas as $data) {
            // Xác định badge dựa trên logic của bạn (ví dụ: có giá gốc là Sale)
            $badge = null;
            if ($data->gia_goc && $data->gia_goc > $data->gia_ban) {
                $badge = 'Sale';
            }
            // Bạn có thể thêm các điều kiện khác cho 'New' hoặc 'Popular' ở đây
            // Ví dụ: if (now()->diffInDays($data->created_at) < 30) { $badge = 'New'; }

            $products[] = [
                'id' => $data->product_id,
                'name' => $data->ten_san_pham,
                'price' => $data->gia_ban, // Giá sau khuyến mãi
                'original_price' => $data->gia_goc, // Giá gốc
                'image' => $data->image,
                'slug' => $data->slug,
                'category_id' => $data->danh_muc_san_pham,
                'brand_id' => $data->thuongHieu,
                'rating' => round(rand(35, 50) / 10, 1), // Tạo rating ngẫu nhiên từ 3.5 đến 5.0
                'reviews' => rand(100, 1000), // Số lượng review ngẫu nhiên
                // Đặc điểm được hardcode, bạn có thể lấy từ DB nếu có cột 'features'
                'features' => ['Màn hình OLED', 'Camera 48MP', 'Thiết kế cao cấp'],
                'badge' => $badge, // Thêm badge vào dữ liệu sản phẩm
                'description' => $data->mo_ta_chi_tiet ?? 'Chưa có mô tả chi tiết cho sản phẩm này.', // Giả sử 'mo_ta' là cột mô tả của bạn
                'price_after_discount' => $data->gia_ban, // Giả sử gia_ban là giá cuối cùng
                'discount' => ($data->gia_goc && $data->gia_goc > $data->gia_ban) ? round((($data->gia_goc - $data->gia_ban) / $data->gia_goc) * 100) : 0,
            ];
        }

        // Lấy 4 sản phẩm đầu tiên từ danh sách đã chuyển đổi để làm sản phẩm nổi bật
        // Bạn có thể thay đổi logic này để lấy sản phẩm nổi bật thực sự từ DB
        $featuredProducts = array_slice($products, 0, 4);

        // Truyền cả sản phẩm nổi bật và tất cả sản phẩm đến view
        return view('client.sanpham.home', compact('products', 'featuredProducts'));
    }

    /**
     * Hiển thị chi tiết một sản phẩm cụ thể.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        // Lấy sản phẩm chính cùng với các biến thể, màu sắc và kích thước của chúng
        $sanPham = SanPham::with(['variants.color', 'variants.size'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Chuyển đổi dữ liệu sản phẩm chính sang định dạng mà view mong đợi
        $product = [
            'product_id' => $sanPham->product_id,
            'name' => $sanPham->ten_san_pham,
            'image' => $sanPham->image,
            'rating' => round(rand(35, 50) / 10, 1),
            'price_after_discount' => $sanPham->gia_ban,
            'original_price' => $sanPham->gia_goc,
            'discount' => ($sanPham->gia_goc && $sanPham->gia_goc > $sanPham->gia_ban) ? round(abs($sanPham->gia_goc - $sanPham->gia_ban) / $sanPham->gia_goc * 100) : 0,
            'description' => $sanPham->mo_ta_chi_tiet ?? 'Chưa có mô tả chi tiết cho sản phẩm này.',
            // THAY ĐỔI DÒNG NÀY: Truyền trực tiếp Eloquent Collection của variants
            'variants' => $sanPham->variants,
        ];

        // Lấy các sản phẩm liên quan (cùng danh mục, không phải sản phẩm hiện tại)
        $relatedProducts = SanPham::where('category_id', $sanPham->danh_muc_san_pham)
            ->where('product_id', '!=', $sanPham->product_id)
            ->limit(4)
            ->get();

        // Chuyển đổi sản phẩm liên quan sang định dạng mong muốn
        $transformedRelatedProducts = [];
        foreach ($relatedProducts as $data) {
            $badge = null;
            if ($data->gia_goc && $data->gia_goc > $data->gia_ban) {
                $badge = 'Sale';
            }
            $transformedRelatedProducts[] = [
                'id' => $data->product_id,
                'name' => $data->ten_san_pham,
                'price' => $data->gia_ban,
                'original_price' => $data->gia_goc,
                'image' => $data->image,
                'slug' => $data->slug,
                'category_id' => $data->danh_muc_san_pham,
                'brand_id' => $data->thuongHieu,
                'rating' => round(rand(35, 50) / 10, 1),
                'reviews' => rand(100, 1000),
                'features' => ['Màn hình OLED', 'Camera 48MP', 'Thiết kế cao cấp'],
                'badge' => $badge,
            ];
        }

        // Truyền sản phẩm đã được chuyển đổi và các sản phẩm liên quan đến view
        return view('client.sanpham.show', compact('product', 'transformedRelatedProducts'));
    }
}
