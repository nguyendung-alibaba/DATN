<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Giao diện đăng ký
    public function register()
    {
        return view('auth.register'); // resources/views/auth/register.blade.php
    }

    // Xử lý đăng ký
    public function postRegister(RegisterRequest $request)
    {
        $validatedData = $request->validated();

        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role' => 'client', // Gán mặc định là client
        ]);

        // Đăng nhập ngay sau khi đăng ký
        auth()->login($user);

        return redirect()->route('client.dashboard')->with('success', 'Đăng ký thành công!');
    }

    // Giao diện đăng nhập
    public function login()
    {
        return view('auth.login'); // resources/views/auth/login.blade.php
    }

    // Xử lý đăng nhập + phân luồng theo role
    public function postLogin(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Phân luồng theo role
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Chào mừng Admin!');
            } else {
                return redirect()->route('client.dashboard')->with('success', 'Đăng nhập thành công!');
            }
        }

        // Sai thông tin đăng nhập
        return redirect()->back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác.',
        ])->withInput();
    }

    // Đăng xuất
    public function logout()
    {
        auth()->logout();
        return redirect()->route('login')->with('success', 'Đăng xuất thành công!');
    }
}
