<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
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
        $request->validate([
            'ten_san_pham' => 'required',
            'category_id'  => 'required|integer',
            'brand_id'     => 'nullable|integer',
            'gia_ban'      => 'required|numeric',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Sinh slug duy nhất
        $slug = $request->slug ?? Str::slug($request->ten_san_pham);
        $original_slug = $slug;
        $count = 1;
        while (SanPham::where('slug', $slug)->exists()) {
            $slug = $original_slug . '-' . $count;
            $count++;
        }

        // Chuẩn bị dữ liệu sản phẩm
        $data = $request->all();
        $data['slug'] = $slug;

        // Xử lý ảnh
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path = $image->store('uploads/sanpham', 'public');
            $data['image'] = $path;
        }

        $data['gia_goc']        = $request->gia_goc ?? 0;
        $data['so_luong_ton']   = $request->so_luong_ton ?? 0;
        $data['mo_ta_ngan']     = $request->mo_ta_ngan ?? '';
        $data['mo_ta_chi_tiet'] = $request->mo_ta_chi_tiet ?? '';
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_bestseller'] = $request->has('is_bestseller') ? 1 : 0;
        $data['trang_thai']     = $request->trang_thai ?? 1;

        $sanpham = SanPham::create($data);

        // Xử lý biến thể
        if ($request->has('variants')) {
            foreach ($request->variants as $variant) {
                if (!empty($variant['color_id']) && !empty($variant['size_id'])) {
                    Variant::create([
                        'product_id' => $sanpham->product_id,
                        'color_id'   => $variant['color_id'],
                        'size_id'    => $variant['size_id'],
                        'price'      => $variant['price'] ?? 0,
                        'quantity'   => $variant['quantity'] ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('admin.sanpham.show', $sanpham->product_id)
            ->with('success', 'Đã thêm sản phẩm thành công!');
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

    $data = $request->except(['_token', '_method']);

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = uniqid(). '.' . $image->getClientOriginalExtension();
        $image->move(public_path('uploads/sanpham'), $imageName);
        $data['image'] = 'uploads/sanpham/' . $imageName;
    } else {
        $data['image'] = $sanpham->image; // Giữ ảnh cũ nếu không upload ảnh mới
    }

    $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
    $data['is_bestseller'] = $request->has('is_bestseller') ? 1 : 0;

    $sanpham->update($data);

    return redirect()->route('admin.sanpham.index')->with('success', 'Cập nhật thành công.');
}


    public function destroy($id)
    {
        $sanpham = SanPham::findOrFail($id);
        // Xóa ảnh cũ nếu có
        if ($sanpham->image && Storage::disk('public')->exists($sanpham->image)) {
            Storage::disk('public')->delete($sanpham->image);
        }
        $sanpham->delete();
        return redirect()->route('admin.sanpham.index')->with('success', 'Đã xóa sản phẩm!');
    }
}
