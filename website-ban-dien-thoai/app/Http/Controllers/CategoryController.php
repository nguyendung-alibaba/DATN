<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DanhMucSanPham;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categories = DanhMucSanPham::search($search)->paginate(10);
        return view('admin.danhmuc.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.danhmuc.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'ten_danh_muc' => 'required|string|max:255',
        ]);

        DanhMucSanPham::create($request->all());
        return redirect()->route('danhmuc.index')->with('success', 'Danh mục đã được tạo thành công');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = DanhMucSanPham::findOrFail($id);
        return view('admin.danhmuc.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = DanhMucSanPham::findOrFail($id);
        return view('admin.danhmuc.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'ten_danh_muc' => 'required|string|max:255',
            'mo_ta' => 'nullable|string|max:255',
        ]);

        $category = DanhMucSanPham::findOrFail($id);
        $category->ten_danh_muc = $data['ten_danh_muc'];
        $category->mo_ta = $data['mo_ta'];
        $category->save();
        return redirect()->route('danhmuc.index')->with('success', 'Danh mục đã được cập nhật thành công');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $category = DanhMucSanPham::findOrFail($id);
            // $category->sanPhams()->delete();
            $category->delete();
            DB::commit();
            return redirect()->route('danhmuc.index')->with('success', 'Danh mục đã được xóa thành công');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->route('danhmuc.index')->with('error', 'Danh mục không tồn tại');
        }
    }
}
