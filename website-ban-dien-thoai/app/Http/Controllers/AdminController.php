<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard() { return view('admin.dashboard'); }
    public function taikhoan() { return view('admin.taikhoan'); }
    public function sanpham() { return view('admin.sanpham'); }
    public function donhang() { return view('admin.donhang'); }
    public function danhmuc() { return view('admin.danhmuc'); }
    public function khachhang() { return view('admin.khachhang'); }
    public function voucher() { return view('admin.voucher'); }
    public function baocao() { return view('admin.baocao'); }
}
