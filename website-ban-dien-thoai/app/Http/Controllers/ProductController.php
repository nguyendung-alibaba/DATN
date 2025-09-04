<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SanPham;
use App\Models\Variant;
use App\Models\Color;
use App\Models\Size;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use App\Models\Review;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = SanPham::with('images', 'cauHinh');

        // Apply price range filter
        if ($request->filled('min_price')) {
            $query->where('gia_ban', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('gia_ban', '<=', $request->max_price);
        }

        // Apply category filter
        if ($request->filled('category_id')) {
            $query->where('danh_muc_san_pham', $request->category_id);
        }

        // Apply brand filter by product name
        if ($request->filled('brand')) {
            $brands = is_array($request->brand) ? $request->brand : [$request->brand];
            $query->where(function ($q) use ($brands) {
                foreach ($brands as $brand) {
                    $q->orWhere('ten_san_pham', 'like', '%' . $brand . '%');
                }
            });
        }

        // Apply sorting
        switch ($request->sort) {
            case 'price_asc':
                $query->orderBy('gia_ban', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('gia_ban', 'desc');
                break;
            case 'popular':
                $query->orderBy('luot_xem', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $datas = $query->get();
        $products = $datas->map(function ($data) {
            $features = [];
            if ($data->cauHinh) {
                if ($data->cauHinh->man_hinh) {
                    $features[] = 'Màn hình: ' . $data->cauHinh->man_hinh;
                }
                if ($data->cauHinh->camera_sau) {
                    $features[] = 'Camera sau: ' . $data->cauHinh->camera_sau;
                }
                if ($data->cauHinh->camera_truoc) {
                    $features[] = 'Camera trước: ' . $data->cauHinh->camera_truoc;
                }
                if ($data->cauHinh->chip) {
                    $features[] = 'Chip: ' . $data->cauHinh->chip;
                }
            }

            $badge = null;
            if ($data->gia_goc && $data->gia_goc > $data->gia_ban) {
                $badge = 'Sale';
            }

            $images = [$data->image];
            if ($data->images && $data->images->count() > 0) {
                foreach ($data->images as $img) {
                    $images[] = $img->image_path;
                }
            }

            return [
                'id' => $data->product_id,
                'name' => $data->ten_san_pham,
                'price' => $data->gia_ban,
                'original_price' => $data->gia_goc,
                'image' => $data->image, // Giữ lại khóa 'image'
                'images' => $images,
                'slug' => $data->slug,
                'category_id' => $data->danh_muc_san_pham,
                'brand_id' => $data->thuongHieu,
                'rating' => round(rand(35, 50) / 10, 1),
                'reviews' => rand(100, 1000),
                'features' => $features,
                'badge' => $badge,
                'description' => $data->mo_ta_chi_tiet ?? 'Chưa có mô tả chi tiết cho sản phẩm này.',
                'price_after_discount' => $data->gia_ban,
                'discount' => ($data->gia_goc && $data->gia_goc > $data->gia_ban) ? round((($data->gia_goc - $data->gia_ban) / $data->gia_goc) * 100) : 0,
            ];
        })->all();

        $featuredProducts = array_slice($products, 0, 4);

        $minPrice = SanPham::min('gia_ban') ?? 0;
        $maxPrice = SanPham::max('gia_ban') ?? 1000000;

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'products' => $products,
                'total' => count($products),
                'html' => view('client.sanpham.product-list', compact('products'))->render()
            ]);
        }

        return view('client.sanpham.home', compact('products', 'featuredProducts', 'minPrice', 'maxPrice'));
    }

    public function show($slug)
    {
        $sanPham = SanPham::with(['variants.color', 'variants.size', 'images', 'cauHinh', 'reviews.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        $images = [$sanPham->image];
        if ($sanPham->images && $sanPham->images->count() > 0) {
            foreach ($sanPham->images as $img) {
                $images[] = $img->image_path;
            }
        }

        $reviews = Review::with('user')
        ->where('product_id', $sanPham->product_id)
        ->where('status', 'approved')
        ->latest()
        ->get();

        $product = [
            'id' => $sanPham->product_id,
            'name' => $sanPham->ten_san_pham,
            'image' => $sanPham->image, // Giữ lại khóa 'image'
            'images' => $images,
            'rating' => round(rand(35, 50) / 10, 1),
            'price_after_discount' => $sanPham->gia_ban,
            'original_price' => $sanPham->gia_goc,
            'discount' => ($sanPham->gia_goc && $sanPham->gia_goc > $sanPham->gia_ban) ? round(abs($sanPham->gia_goc - $sanPham->gia_ban) / $sanPham->gia_goc * 100) : 0,
            'description' => $sanPham->mo_ta_chi_tiet ?? 'Chưa có mô tả chi tiết cho sản phẩm này.',
            'variants' => $sanPham->variants,
            'cauHinh' => $sanPham->cauHinh,
            'reviews' => $reviews,
        ];

        $relatedProducts = SanPham::with('images', 'cauHinh')
            ->where('category_id', $sanPham->category_id)
            ->where('product_id', '!=', $sanPham->product_id)
            ->limit(4)
            ->get();

        $transformedRelatedProducts = $relatedProducts->map(function ($data) {
            $badge = null;
            if ($data->gia_goc && $data->gia_goc > $data->gia_ban) {
                $badge = 'Sale';
            }

            $features = [];
            if ($data->cauHinh) {
                if ($data->cauHinh->man_hinh) {
                    $features[] = 'Màn hình: ' . $data->cauHinh->man_hinh;
                }
                if ($data->cauHinh->camera_sau) {
                    $features[] = 'Camera sau: ' . $data->cauHinh->camera_sau;
                }
                if ($data->cauHinh->camera_truoc) {
                    $features[] = 'Camera trước: ' . $data->cauHinh->camera_truoc;
                }
                if ($data->cauHinh->chip) {
                    $features[] = 'Chip: ' . $data->cauHinh->chip;
                }
            }

            $relatedImages = [$data->image];
            if ($data->images && $data->images->count() > 0) {
                foreach ($data->images as $img) {
                    $relatedImages[] = $img->image_path;
                }
            }

            return [
                'id' => $data->product_id,
                'name' => $data->ten_san_pham,
                'price' => $data->gia_ban,
                'original_price' => $data->gia_goc,
                'image' => $data->image, // Giữ lại khóa 'image'
                'images' => $relatedImages,
                'slug' => $data->slug,
                'category_id' => $data->danh_muc_san_pham,
                'brand_id' => $data->thuongHieu,
                'rating' => round(rand(35, 50) / 10, 1),
                'reviews' => rand(100, 1000),
                'features' => $features,
                'badge' => $badge,
            ];
        })->all();


        return view('client.sanpham.show', compact('product', 'transformedRelatedProducts', 'reviews'));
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

        $sanPham = SanPham::where('product_id', $request->product_id)->first();
        if (!$sanPham || ($sanPham->trang_thai ?? 0) == 0) {
            Log::warning('Cố gắng thêm sản phẩm không hợp lệ', ['product_id' => $request->product_id]);
            return back()->withErrors(['product_id' => 'Sản phẩm đã ngừng kinh doanh.'])->withInput();
        }

        $variant = Variant::where('id', $request->variant_id)
            ->where('product_id', $request->product_id)
            ->first();

        if (!$variant || ($variant->trang_thai ?? 0) == 0) {
            Log::warning('Cố gắng chọn biến thể sai hoặc đã tắt', [
                'variant_id' => $request->variant_id,
                'product_id' => $request->product_id,
            ]);
            return back()->withErrors(['variant_id' => 'Biến thể không hợp lệ hoặc đã bị tắt.'])->withInput();
        }

        if ($variant->so_luong < $request->quantity) {
            return back()->withErrors(['quantity' => 'Không đủ số lượng tồn kho.'])->withInput();
        }

        return redirect()->route('cart.index')->with('success', 'Sản phẩm đã được thêm vào giỏ hàng.');
    }
}
