<?php

namespace App\Http\Controllers;

use App\Models\DanhMucSanPham;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class DanhMucSanPhamController extends Controller
{
    public function index()
    {
        $danhMucSanPhams = DanhMucSanPham::orderBy('category_id')->paginate(10);
        return view('admin.categories.index', compact('danhMucSanPhams'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'ten_danh_muc' => 'required|string|max:100|unique:danh_muc_san_pham,ten_danh_muc',
            'mo_ta' => 'nullable|string',
        ], [
            'ten_danh_muc.required' => 'Tên danh mục không được để trống.',
            'ten_danh_muc.max' => 'Tên danh mục không được vượt quá 100 ký tự.',
            'ten_danh_muc.unique' => 'Tên danh mục đã tồn tại.',
        ]);

        try {
            DanhMucSanPham::create([
                'ten_danh_muc' => $request->ten_danh_muc,
                'mo_ta' => $request->mo_ta,
            ]);

            Session::flash('success', 'Thêm danh mục thành công!');
            return redirect()->route('categories.index');
        } catch (\Exception $e) {
            Log::error("Lỗi khi thêm danh mục: " . $e->getMessage());
            return redirect()->back()->withInput()->withErrors(['error' => 'Đã xảy ra lỗi. Vui lòng thử lại.']);
        }
    }

    public function edit(DanhMucSanPham $category)
    {
        return view('admin.categories.edit', ['danhMucSanPham' => $category]);
    }

    public function update(Request $request, DanhMucSanPham $category)
    {
        $request->validate([
            'ten_danh_muc' => 'required|string|max:100|unique:danh_muc_san_pham,ten_danh_muc,' . $category->category_id . ',category_id',
            'mo_ta' => 'nullable|string',
        ], [
            'ten_danh_muc.required' => 'Tên danh mục không được để trống.',
            'ten_danh_muc.max' => 'Tên danh mục không được vượt quá 100 ký tự.',
            'ten_danh_muc.unique' => 'Tên danh mục đã tồn tại.',
        ]);

        try {
            $category->update([
                'ten_danh_muc' => $request->ten_danh_muc,
                'mo_ta' => $request->mo_ta,
            ]);

            Session::flash('success', 'Cập nhật danh mục thành công!');
            return redirect()->route('categories.index');
        } catch (\Exception $e) {
            Log::error("Lỗi khi cập nhật danh mục: " . $e->getMessage());
            return redirect()->back()->withInput()->withErrors(['error' => 'Đã xảy ra lỗi khi cập nhật.']);
        }
    }

    public function destroy(DanhMucSanPham $category)
    {
        try {
            if ($category->sanPhams()->count() > 0) {
                Session::flash('error', 'Không thể xóa danh mục vì có sản phẩm đang sử dụng.');
                return redirect()->back();
            }

            $category->delete();
            Session::flash('success', 'Xóa danh mục thành công!');
            return redirect()->route('categories.index');
        } catch (\Exception $e) {
            Log::error("Lỗi khi xóa danh mục: " . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Xóa danh mục thất bại.']);
        }
    }
}
