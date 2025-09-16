<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SanPham;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('query');
        $sort = $request->input('sort');

        // Khởi tạo query
        $sanPhamQuery = SanPham::where('ten_san_pham', 'like', '%' . $query . '%');

        // Áp dụng sắp xếp
        if ($sort === 'price_asc') {
            $sanPhamQuery->orderBy('gia_ban', 'asc');
        } elseif ($sort === 'price_desc') {
            $sanPhamQuery->orderBy('gia_ban', 'desc');
        } elseif ($sort === 'newest') {
            $sanPhamQuery->orderBy('created_at', 'desc');
        } else {
            $sanPhamQuery->orderBy('product_id', 'desc'); // Mặc định
        }

        // Lấy dữ liệu
        $results = $sanPhamQuery->get();

        // Đếm số lượng kết quả
        $soLuong = $results->count();

        // Trả về view
        return view('client.search', compact('query', 'results', 'soLuong', 'sort'));
    }


    // gợi ý các sản phẩm khi ấn vào thanh tìm kiếm
    public function autocomplete(Request $request)
    {
        $term = $request->get('term');

        $products = SanPham::where('ten_san_pham', 'LIKE', '%' . $term . '%')
            ->select('ten_san_pham', 'slug', 'gia_ban', 'image')
            ->limit(5)
            ->get();

        return response()->json($products);
    }
}
