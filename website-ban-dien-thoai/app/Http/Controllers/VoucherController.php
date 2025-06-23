<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::latest()->paginate(10);
        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        return view('admin.vouchers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|unique:vouchers,code',
            'description' => 'nullable|string',
            'discount' => 'required|integer|min:1|max:100',
            'expired_at' => 'nullable|date|after:today',
            'is_active' => 'boolean',
        ]);

        Voucher::create($data);
        return redirect()->route('vouchers.index')->with('success', 'Thêm voucher thành công!');
    }

    public function edit(Voucher $voucher)
    {
        return view('admin.vouchers.edit', compact('voucher'));
    }

    public function update(Request $request, Voucher $voucher)
    {
        $data = $request->validate([
            'code' => 'required|unique:vouchers,code,' . $voucher->id,
            'description' => 'nullable|string',
            'discount' => 'required|integer|min:1|max:100',
            'expired_at' => 'nullable|date|after:today',
            'is_active' => 'boolean',
        ]);

        $voucher->update($data);
        return redirect()->route('vouchers.index')->with('success', 'update voucher thành công!');
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();
        return back()->with('success', 'Xoá voucher thành công!');;
    }
}
