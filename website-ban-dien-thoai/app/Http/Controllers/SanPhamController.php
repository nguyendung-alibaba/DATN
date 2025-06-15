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
<<<<<<< HEAD

=======
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
    public function index()
    {
        $sanphams = SanPham::with(['danhMuc', 'thuongHieu'])->get();
        return view('sanpham.index', compact('sanphams'));
    }

    public function create()
    {
        $danhmucs = DanhMucSanPham::all();
        $thuonghieus = ThuongHieu::all();
        $colors = Color::all();
        $sizes = Size::all();
        return view('sanpham.create', compact('danhmucs', 'thuonghieus', 'colors', 'sizes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ten_san_pham' => 'required',
<<<<<<< HEAD
            'category_id' => 'required|integer',
            'brand_id' => 'nullable|integer',
            'gia_ban' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
=======
            'category_id'  => 'required|integer',
            'brand_id'     => 'nullable|integer',
            'gia_ban'      => 'required|numeric',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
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

<<<<<<< HEAD
        $data['gia_goc'] = $request->gia_goc ?? 0;
        $data['so_luong_ton'] = $request->so_luong_ton ?? 0;
        $data['mo_ta_ngan'] = $request->mo_ta_ngan ?? '';
        $data['mo_ta_chi_tiet'] = $request->mo_ta_chi_tiet ?? '';
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_bestseller'] = $request->has('is_bestseller') ? 1 : 0;
        $data['trang_thai'] = $request->trang_thai ?? 1;
=======
        $data['gia_goc']        = $request->gia_goc ?? 0;
        $data['so_luong_ton']   = $request->so_luong_ton ?? 0;
        $data['mo_ta_ngan']     = $request->mo_ta_ngan ?? '';
        $data['mo_ta_chi_tiet'] = $request->mo_ta_chi_tiet ?? '';
        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_bestseller'] = $request->has('is_bestseller') ? 1 : 0;
        $data['trang_thai']     = $request->trang_thai ?? 1;
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb

        $sanpham = SanPham::create($data);

        // Xử lý biến thể
<<<<<<< HEAD


        //start update create variant
        if ($request->has('variants')) {
            foreach ($request->variants as $variant) {
                if (!empty($variant['color_id']) && !empty($variant['size_id'])) {
                    if (!empty($variant['thumbnail'])) {
                        $path = $variant['thumbnail']->store('uploads/sanpham', 'public');
                        $variant['thumbnail'] = $path;
                    }
                    Variant::create([
                        'product_id' => $sanpham->product_id,
                        'color_id' => $variant['color_id'],
                        'size_id' => $variant['size_id'],
                        'price' => $variant['price'] ?? 0,
                        'quantity' => $variant['quantity'] ?? 0,
                        'thumbnail' => $variant['thumbnail'] ?? '',
=======
        if ($request->has('variants')) {
            foreach ($request->variants as $variant) {
                if (!empty($variant['color_id']) && !empty($variant['size_id'])) {
                    Variant::create([
                        'product_id' => $sanpham->product_id,
                        'color_id'   => $variant['color_id'],
                        'size_id'    => $variant['size_id'],
                        'price'      => $variant['price'] ?? 0,
                        'quantity'   => $variant['quantity'] ?? 0,
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
                    ]);
                }
            }
        }
<<<<<<< HEAD
        //end update create variant
=======
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb

        return redirect()->route('sanpham.show', $sanpham->product_id)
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

        return view('sanpham.show', compact('sanpham'));
    }

    public function edit($id)
    {
        $sanpham = SanPham::with(['variants.color', 'variants.size'])->findOrFail($id);
        $danhmucs = DanhMucSanPham::all();
        $thuonghieus = ThuongHieu::all();
        $colors = Color::all();
        $sizes = Size::all();
        return view('sanpham.edit', compact('sanpham', 'danhmucs', 'thuonghieus', 'colors', 'sizes'));
    }

    public function update(Request $request, $id)
<<<<<<< HEAD
    {
        $sanpham = SanPham::findOrFail($id);

        $data = $request->except(['_token', '_method']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/sanpham'), $imageName);
            $data['image'] = 'uploads/sanpham/' . $imageName;
        } else {
            $data['image'] = $sanpham->image; // Giữ ảnh cũ nếu không upload ảnh mới
        }

        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        $data['is_bestseller'] = $request->has('is_bestseller') ? 1 : 0;

        $sanpham->update($data);

        //start update create variant
        $variantUpdatedId = [];

        if ($request->has('variants')) {
            foreach ($request->variants as $variant) {
                if (!empty($variant['variant_id'])) {
                    $variantUpdated = Variant::findOrFail($variant['variant_id']);
                    $pathThumbnailOld = $variantUpdated->thumbnail;
                    if (!empty($variant['thumbnail'])) {
                        $path = $variant['thumbnail']->store('uploads/sanpham', 'public');
                        $variant['thumbnail'] = $path;
                    }
                    $variantUpdated->update([
                        'product_id' => $sanpham->product_id,
                        'color_id' => $variant['color_id'],
                        'size_id' => $variant['size_id'],
                        'price' => $variant['price'] ?? 0,
                        'quantity' => $variant['quantity'] ?? 0,
                        'thumbnail' => $variant['thumbnail'] ?? $pathThumbnailOld,
                    ]);

                    $variantUpdatedId[] = $variantUpdated->id;
                } else {
                    $variantExited = Variant::query()->where([
                        'product_id' => $sanpham->product_id,
                        'color_id' => $variant['color_id'],
                        'size_id' => $variant['size_id'],
                    ])->first();

                    if (!empty($variant['thumbnail'])) {
                        $path = $variant['thumbnail']->store('uploads/sanpham', 'public');
                        $variant['thumbnail'] = $path;
                    }

                    if (!empty($variantExited)) {
                        $pathThumbnailOld = $variantExited->thumbnail;
                        $variantExited->update([
                            'price' => $variant['price'] ?? 0,
                            'quantity' => $variantExited->quantity + $variant['quantity'] ?? 0,
                            'thumbnail' => $variant['thumbnail'] ?? $pathThumbnailOld,
                        ]);
                    } else {
                        $variantCreated = Variant::create([
                            'product_id' => $sanpham->product_id,
                            'color_id' => $variant['color_id'],
                            'size_id' => $variant['size_id'],
                            'price' => $variant['price'] ?? 0,
                            'quantity' => $variant['quantity'] ?? 0,
                            'thumbnail' => $variant['thumbnail'] ?? '',
                        ]);
                        $variantUpdatedId[] = $variantCreated->id;
                    }

                }
            }
        }


        Variant::query()->whereNotIn('id', $variantUpdatedId)->where('product_id', $sanpham->product_id)->delete();
        //end update create variant

        return redirect()->route('sanpham.index')->with('success', 'Cập nhật thành công.');
    }

=======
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

    return redirect()->route('sanpham.index')->with('success', 'Cập nhật thành công.');
}

>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb

    public function destroy($id)
    {
        $sanpham = SanPham::findOrFail($id);
        // Xóa ảnh cũ nếu có
        if ($sanpham->image && Storage::disk('public')->exists($sanpham->image)) {
            Storage::disk('public')->delete($sanpham->image);
        }
<<<<<<< HEAD
         //start update create variant
        $variants = $sanpham->variants;

        if (!empty($variants)) {
            foreach ($variants as $variant) {
                if ($variant->thumbnail && Storage::disk('public')->exists($variant->thumbnail)) {
                    Storage::disk('public')->delete($variant->thumbnail);
                }
                $variant->delete();
            }
        }
        //end update create variant
=======
>>>>>>> 45fabc7b97d9e9bdf61aa387c8dc17efe33339eb
        $sanpham->delete();
        return redirect()->route('sanpham.index')->with('success', 'Đã xóa sản phẩm!');
    }
}
