<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Danh sách user
    public function index(Request $request)
{
    $query = User::query();

    // Lọc theo vai trò
    if ($request->filled('role')) {
        $query->where('role', $request->role);
    }

    

    // Sắp xếp theo ID
    if ($request->filled('sort_id')) {
        $query->orderBy('id', $request->sort_id);
    } else {
        $query->orderBy('id', 'desc'); // mặc định ID giảm dần
    }

    $users = $query->paginate(10)->appends($request->query());

    return view('admin.users.index', compact('users'));
}


    // Xem chi tiết user
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    // Xóa user
    public function destroy(User $user)
    {
        // Không cho admin tự xoá chính mình
        if (auth()->id() === $user->id) {
            return redirect()->route('users.index')->with('error', 'Bạn không thể xóa chính mình!');
        }

        // Không cho admin xoá các admin khác
        if ($user->role === 'admin') {
            return redirect()->route('users.index')->with('error', 'Bạn không thể xóa tài khoản quản trị viên khác!');
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'Xóa tài khoản thành công');
    }
}
