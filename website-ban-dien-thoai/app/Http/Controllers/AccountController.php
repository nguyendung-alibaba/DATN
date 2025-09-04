<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    // Trang xem thông tin cá nhân
    public function index()
    {
        $user = Auth::user();
        return view('admin.account.index', compact('user'));
    }

    // Trang chỉnh sửa thông tin
    public function edit()
    {
        $user = Auth::user();
        return view('admin.account.edit', compact('user'));
    }

    // Lưu cập nhật thông tin
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
        ]);

        $user = Auth::user();
        $user->update($request->only('name', 'email'));

        return redirect()->route('account.index')->with('success', 'Cập nhật thông tin thành công');
    }

    // Trang đổi mật khẩu
    public function editPassword()
    {
        return view('admin.account.password');
    }

    // Lưu đổi mật khẩu
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed'
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng']);
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return redirect()->route('account.index')->with('success', 'Đổi mật khẩu thành công');
    }
}
