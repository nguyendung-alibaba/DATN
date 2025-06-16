<?php

namespace App\Http\Controllers;

use App\Models\Color;
use App\Models\DanhMucSanPham;
use App\Models\SanPham;
use App\Models\Size;
use App\Models\ThuongHieu;
use App\Models\Variant;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SanPhamController extends Controller
{
    /**
     * Hiển thị danh sách sản phẩm.
     */
    public function index()
    {
        // Eager load các quan hệ để tối ưu truy vấn
        $sanphams = SanPham::with(['danhMuc', 'thuongHieu', 'variants.color', 'variants.size'])
            ->latest() // Sắp xếp sản phẩm mới nhất lên đầu
            ->get();
        return view('admin.sanpham.index', compact('sanphams'));
    }

    /**
     * Hiển thị form tạo mới sản phẩm.
     */
    public function create()
    {
        $danhmucs = DanhMucSanPham::all();
        $thuonghieus = ThuongHieu::all();
        $colors = Color::all();
        $sizes = Size::all();
        return view('admin.sanpham.create', compact('danhmucs', 'thuonghieus', 'colors', 'sizes'));
    }

    /**
     * Lưu sản phẩm mới vào CSDL.
     */
    public function store(Request $request)
    {
        $validatedData = $this->validateRequest($request);

        DB::beginTransaction();
        try {
            // Lấy dữ liệu cho sản phẩm chính
            $productData = Arr::except($validatedData, ['image', 'variants']);
            $productData['slug'] = $this->generateUniqueSlug($request->ten_san_pham);

            // Xử lý ảnh sản phẩm chính
            if ($request->hasFile('image')) {
                $productData['image'] = $this->handleImageUpload($request->file('image'), 'products');
            }

            // Tạo sản phẩm
            $sanpham = SanPham::create($productData);

            // Tạo các biến thể cho sản phẩm
            $this->syncVariants($request, $sanpham);

            DB::commit();

            return redirect()->route('sanpham.index')
                ->with('success', 'Đã thêm sản phẩm thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            // Nếu có lỗi, xóa ảnh đã lỡ upload
            if (isset($productData['image']) && Storage::disk('public')->exists($productData['image'])) {
                Storage::disk('public')->delete($productData['image']);
            }
            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Hiển thị thông tin chi tiết của một sản phẩm.
     */
    public function show($id)
    {
        $sanpham = SanPham::with(['danhMuc', 'thuongHieu', 'variants.color', 'variants.size'])->findOrFail($id);
        return view('admin.sanpham.show', compact('sanpham'));
    }

    /**
     * Hiển thị form chỉnh sửa sản phẩm.
     */
    public function edit($id)
    {
        $sanpham = SanPham::with(['variants'])->findOrFail($id);
        $danhmucs = DanhMucSanPham::all();
        $thuonghieus = ThuongHieu::all();
        $colors = Color::all();
        $sizes = Size::all();
        return view('admin.sanpham.edit', compact('sanpham', 'danhmucs', 'thuonghieus', 'colors', 'sizes'));
    }

    /**
     * Cập nhật sản phẩm trong CSDL.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $this->validateRequest($request, $id);
        $sanpham = SanPham::findOrFail($id);

        DB::beginTransaction();
        try {
            // Lấy dữ liệu cho sản phẩm chính
            $productData = Arr::except($validatedData, ['image', 'variants']);

            // Cập nhật slug nếu tên sản phẩm thay đổi
            if ($request->ten_san_pham !== $sanpham->ten_san_pham) {
                $productData['slug'] = $this->generateUniqueSlug($request->ten_san_pham, $id);
            }

            // Xử lý ảnh sản phẩm chính
            if ($request->hasFile('image')) {
                $productData['image'] = $this->handleImageUpload($request->file('image'), 'products', $sanpham->image);
            }

            // Cập nhật sản phẩm
            $sanpham->update($productData);

            // Đồng bộ hóa các biến thể (Thêm/Sửa/Xóa)
            $this->syncVariants($request, $sanpham);

            DB::commit();

            return redirect()->route('sanpham.index')->with('success', 'Cập nhật sản phẩm thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }


    /**
     * Xóa sản phẩm khỏi CSDL.
     */
    public function destroy($id)
    {
        $sanpham = SanPham::with('variants')->findOrFail($id);

        DB::beginTransaction();
        try {
            // Xóa ảnh của các biến thể
            foreach ($sanpham->variants as $variant) {
                if ($variant->thumbnail) {
                    $this->deleteImage($variant->thumbnail);
                }
            }
            // Dòng này không cần thiết nếu DB có foreign key on cascade delete
            // $sanpham->variants()->delete();

            // Xóa ảnh của sản phẩm chính
            if ($sanpham->image) {
                $this->deleteImage($sanpham->image);
            }

            // Xóa sản phẩm (và các biến thể liên quan nhờ cascade)
            $sanpham->delete();

            DB::commit();

            return redirect()->route('sanpham.index')->with('success', 'Đã xóa sản phẩm thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi xóa: ' . $e->getMessage());
        }
    }


    // ===================================================================
    // ======================= CÁC HÀM PRIVATE HELPER =======================
    // ===================================================================

    /**
     * Hàm private để đồng bộ hóa các biến thể (Thêm/Sửa/Xóa).
     * Được sử dụng bởi cả store() và update().
     */
    private function syncVariants(Request $request, SanPham $sanpham)
    {
        $existingVariantIds = $sanpham->variants->pluck('id')->toArray();
        $submittedVariantIds = [];

        if ($request->has('variants')) {
            foreach ($request->variants as $variantData) {
                $variantId = $variantData['id'] ?? null;

                $dataForSync = Arr::except($variantData, ['id', 'thumbnail', 'current_thumbnail']);

                // Xử lý upload ảnh thumbnail của biến thể
                if (isset($variantData['thumbnail']) && $variantData['thumbnail'] instanceof UploadedFile) {
                    // Nếu có file mới được tải lên
                    $oldThumbnail = $variantData['current_thumbnail'] ?? null;
                    $dataForSync['thumbnail'] = $this->handleImageUpload($variantData['thumbnail'], 'variants', $oldThumbnail);
                } elseif (isset($variantData['current_thumbnail'])) {
                    // Không có file mới, giữ lại đường dẫn ảnh cũ
                    $dataForSync['thumbnail'] = $variantData['current_thumbnail'];
                }

                // Sử dụng updateOrCreate để xử lý cả thêm mới và cập nhật
                $variant = Variant::updateOrCreate(
                    ['id' => $variantId], // Điều kiện tìm kiếm (id=null cho trường hợp tạo mới)
                    array_merge(['product_id' => $sanpham->product_id], $dataForSync) // Dữ liệu
                );

                $submittedVariantIds[] = $variant->id;
            }
        }

        // Xác định và xóa các biến thể đã bị người dùng xóa khỏi form
        $variantIdsToDelete = array_diff($existingVariantIds, $submittedVariantIds);
        if (!empty($variantIdsToDelete)) {
            $variantsToDelete = Variant::whereIn('id', $variantIdsToDelete)->get();
            foreach ($variantsToDelete as $variant) {
                if ($variant->thumbnail) {
                    $this->deleteImage($variant->thumbnail);
                }
                $variant->delete();
            }
        }
    }

    /**
     * Hàm validate request cho store và update.
     */
    private function validateRequest(Request $request, $productId = null)
    {
        $rules = [
            'ten_san_pham' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:danh_muc_san_pham,category_id',
            'brand_id' => 'nullable|integer|exists:thuong_hieu,brand_id',
            'gia_ban' => 'required|numeric|min:0',
            'gia_goc' => 'nullable|numeric|min:0',
            'so_luong_ton' => 'nullable|integer|min:0',
            'mo_ta_ngan' => 'nullable|string|max:500',
            'mo_ta_chi_tiet' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_featured' => 'nullable|boolean',
            'is_bestseller' => 'nullable|boolean',
            'trang_thai' => 'required|boolean',
            'variants' => 'nullable|array',
            'variants.*.id' => 'nullable|integer|exists:variants,id',
            'variants.*.color_id' => 'required_with:variants|integer|exists:colors,id',
            'variants.*.size_id' => 'required_with:variants|integer|exists:sizes,id',
            'variants.*.price' => 'nullable|numeric|min:0',
            'variants.*.quantity' => 'nullable|integer|min:0',
            'variants.*.thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
        
        // Khi tạo mới, ảnh chính là bắt buộc
        if (!$productId) {
            $rules['image'] = 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
        }

        return $request->validate($rules);
    }

    /**
     * Tạo slug duy nhất.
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
            $slug = $originalSlug . '-' . $count++;
            // Cần reset lại query cho mỗi lần lặp
            $newQuery = SanPham::where('slug', $slug);
             if ($excludeId) {
                $newQuery->where('product_id', '!=', $excludeId);
            }
            $query = $newQuery;
        }

        return $slug;
    }

    /**
     * Xử lý upload ảnh và xóa ảnh cũ nếu có.
     * @param UploadedFile $file File được tải lên
     * @param string $folder Thư mục lưu file
     * @param string|null $oldFilePath Đường dẫn file cũ cần xóa
     * @return string Đường dẫn file mới
     */
    private function handleImageUpload(UploadedFile $file, string $folder, ?string $oldFilePath = null)
    {
        // Xóa file cũ nếu tồn tại
        if ($oldFilePath) {
            $this->deleteImage($oldFilePath);
        }
        // Lưu file mới
        return $file->store($folder, 'public');
    }

    /**
     * Xóa file ảnh khỏi storage.
     */
    private function deleteImage(?string $filePath)
    {
        if ($filePath && Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }
    }
}