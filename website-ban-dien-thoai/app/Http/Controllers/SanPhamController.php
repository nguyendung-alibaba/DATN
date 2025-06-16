<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Color;
use App\Models\Size;
use App\Models\Variant;
use App\Models\SanPham;
use App\Models\DanhMucSanPham;
use App\Models\ThuongHieu;
use Illuminate\Http\Request;

class SanPhamController extends Controller
{
    public function index()
    {
        $sanphams = SanPham::with(['danhMuc', 'thuongHieu'])->get();
        return view('admin.sanpham.index', compact('sanphams'));
    }

    public function create()
    {
        $danhmucs = DanhMucSanPham::all();
        $thuonghieus = ThuongHieu::all();
        $colors = Color::all();
        $sizes = Size::all();
        return view('admin.sanpham.create', compact('danhmucs', 'thuonghieus', 'colors', 'sizes'));
    }

    public function store(Request $request)
    {
        // Validation rules
        $request->validate([
            'ten_san_pham' => 'required|string|max:255',
            'category_id'  => 'required|integer|exists:danh_muc_san_pham,category_id',
            'brand_id'     => 'nullable|integer|exists:thuong_hieu,brand_id',
            'gia_ban'      => 'required|numeric|min:0',
            'gia_goc'      => 'nullable|numeric|min:0',
            'so_luong_ton' => 'nullable|integer|min:0',
            'mo_ta_ngan'   => 'nullable|string|max:500',
            'mo_ta_chi_tiet' => 'nullable|string',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'variants'     => 'nullable|array',
            'variants.*.color_id' => 'required_with:variants|integer|exists:colors,id',
            'variants.*.size_id'  => 'required_with:variants|integer|exists:sizes,id',
            'variants.*.price'    => 'nullable|numeric|min:0',
            'variants.*.quantity' => 'nullable|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            // Sinh slug duy nhất
            $slug = $this->generateUniqueSlug($request->slug ?? $request->ten_san_pham);

            // Chuẩn bị dữ liệu sản phẩm
            $data = [
                'ten_san_pham' => $request->ten_san_pham,
                'slug' => $slug,
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id,
                'gia_ban' => $request->gia_ban,
                'gia_goc' => $request->gia_goc ?? 0,
                'so_luong_ton' => $request->so_luong_ton ?? 0,
                'mo_ta_ngan' => $request->mo_ta_ngan ?? '',
                'mo_ta_chi_tiet' => $request->mo_ta_chi_tiet ?? '',
                'is_featured' => $request->has('is_featured'),
                'is_bestseller' => $request->has('is_bestseller'),
                'trang_thai' => $request->trang_thai ?? 1,
            ];

            // Xử lý ảnh
            if ($request->hasFile('image')) {
                $data['image'] = $this->handleImageUpload($request->file('image'));
            }

            $sanpham = SanPham::create($data);

            // Xử lý biến thể
            $this->handleVariants($request, $sanpham->product_id);

            DB::commit();

            return redirect()->route('sanpham.show', $sanpham->product_id)
                ->with('success', 'Đã thêm sản phẩm thành công!');
        } catch (\Exception $e) {
            DB::rollBack();

            // Xóa ảnh đã upload nếu có lỗi
            if (isset($data['image']) && Storage::disk('public')->exists($data['image'])) {
                Storage::disk('public')->delete($data['image']);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $sanpham = SanPham::with([
            'danhMuc',
            'thuongHieu',
            'variants.color',
            'variants.size'
        ])->findOrFail($id);

        return view('admin.sanpham.show', compact('sanpham'));
    }

    public function edit($id)
    {
        $sanpham = SanPham::with(['variants.color', 'variants.size'])->findOrFail($id);
        $danhmucs = DanhMucSanPham::all();
        $thuonghieus = ThuongHieu::all();
        $colors = Color::all();
        $sizes = Size::all();
        return view('admin.sanpham.edit', compact('sanpham', 'danhmucs', 'thuonghieus', 'colors', 'sizes'));
    }

    public function update(Request $request, $id)
    {
        $sanpham = SanPham::findOrFail($id);

        // Validation rules
        $request->validate([
            'ten_san_pham' => 'required|string|max:255',
            'category_id'  => 'required|integer|exists:danh_muc_san_pham,category_id',
            'brand_id'     => 'nullable|integer|exists:thuong_hieu,brand_id',
            'gia_ban'      => 'required|numeric|min:0',
            'gia_goc'      => 'nullable|numeric|min:0',
            'so_luong_ton' => 'nullable|integer|min:0',
            'mo_ta_ngan'   => 'nullable|string|max:500',
            'mo_ta_chi_tiet' => 'nullable|string',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        DB::beginTransaction();

        try {
            $data = $request->except(['_token', '_method', 'variants']);

            // Xử lý ảnh
            if ($request->hasFile('image')) {
                // Xóa ảnh cũ
                if ($sanpham->image && Storage::disk('public')->exists($sanpham->image)) {
                    Storage::disk('public')->delete($sanpham->image);
                }

                // Upload ảnh mới
                $data['image'] = $this->handleImageUpload($request->file('image'));
            }

            // Xử lý checkbox
            $data['is_featured'] = $request->has('is_featured');
            $data['is_bestseller'] = $request->has('is_bestseller');

            // Cập nhật slug nếu tên sản phẩm thay đổi
            if ($request->ten_san_pham !== $sanpham->ten_san_pham) {
                $data['slug'] = $this->generateUniqueSlug($request->ten_san_pham, $sanpham->product_id);
            }

            $sanpham->update($data);

            // Xử lý cập nhật variants nếu có
            if ($request->has('variants')) {
                // Xóa variants cũ
                $sanpham->variants()->delete();
                // Thêm variants mới
                $this->handleVariants($request, $sanpham->product_id);
            }

            DB::commit();

            return redirect()->route('sanpham.index')
                ->with('success', 'Cập nhật sản phẩm thành công!');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $sanpham = SanPham::findOrFail($id);

        DB::beginTransaction();

        try {
            // Xóa các variants trước
            $sanpham->variants()->delete();

            // Xóa ảnh
            if ($sanpham->image && Storage::disk('public')->exists($sanpham->image)) {
                Storage::disk('public')->delete($sanpham->image);
            }

            $sanpham->delete();

            DB::commit();

            return redirect()->route('sanpham.index')
                ->with('success', 'Đã xóa sản phẩm thành công!');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi xóa sản phẩm: ' . $e->getMessage());
        }
    }

    /**
     * Sinh slug duy nhất
     */
    private function generateUniqueSlug($title, $excludeId = null)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $count = 1;

        $query = SanPham::where('slug', $slug);
        if ($excludeId) {
            $query->where('product_id', '!=', $excludeId);
        }

        while ($query->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;

            $query = SanPham::where('slug', $slug);
            if ($excludeId) {
                $query->where('product_id', '!=', $excludeId);
            }
        }

        return $slug;
    }

    /**
     * Xử lý upload ảnh
     */
    private function handleImageUpload($image)
    {
        $filename = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
        return $image->storeAs('uploads/sanpham', $filename, 'public');
    }

    /**
     * Xử lý variants
     */
    private function handleVariants(Request $request, $productId)
    {
        if ($request->has('variants')) {
            foreach ($request->variants as $variant) {
                if (!empty($variant['color_id']) && !empty($variant['size_id'])) {
                    // Kiểm tra variant đã tồn tại chưa
                    $existingVariant = Variant::where([
                        'product_id' => $productId,
                        'color_id' => $variant['color_id'],
                        'size_id' => $variant['size_id']
                    ])->first();

                    if (!$existingVariant) {
                        Variant::create([
                            'product_id' => $productId,
                            'color_id' => $variant['color_id'],
                            'size_id' => $variant['size_id'],
                            'price' => $variant['price'] ?? 0,
                            'quantity' => $variant['quantity'] ?? 0,
                        ]);
                    }
                }
            }
        }
    }
}
