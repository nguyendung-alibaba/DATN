<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SanPham;

class ProductController extends Controller
{
    public function index()
    {
        $datas = SanPham::all();
        $products = [];
        foreach ($datas as $data) {
            $products[] = [
                'id' => $data->product_id,
                'name' => $data->ten_san_pham,
                'price' => $data->gia_ban,
                'original_price' => $data->gia_goc,
                'image' => $data->image,
                'slug' => $data->slug,
                'category_id' => $data->danhMuc,
                'brand_id' => $data->thuongHieu,
                'rating' => rand(1, 5),
                'reviews' => rand(100, 1000),
                'features' => ['A17 Pro Chip', '48MP Camera', 'Titanium Design'],
            ];
        }
        $featuredProducts = array_slice($products, 0, 4);

        return view('client.sanpham.home', compact('products', 'featuredProducts'));
    }

    public function show($slug)
    {
        $product = SanPham::where('slug', $slug)->first();
        $relatedProducts = SanPham::where('category_id', $product->danhMuc)->where('product_id', '!=', $product->product_id)->get();
        return view('client.sanpham.show', compact('product', 'relatedProducts'));
    }
}
