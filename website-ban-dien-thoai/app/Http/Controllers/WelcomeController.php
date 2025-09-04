<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SanPham;
use Illuminate\Http\Request;


class WelcomeController extends Controller
{
    public function index()
    {
        $productCount = SanPham::count();
        
        return view('welcome', compact('productCount'));
    }
}