<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use App\Models\SanPham;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $pageTitle = 'Dashboard';
        $pageSubtitle = 'Tổng quan về hệ thống quản trị';
        $breadcrumbs = [
            ['title' => 'Dashboard', 'url' => '/admin'],
        ];
        $donHangs = DonHang::latest()->paginate(5);

        $donHangPerDay = DonHang::whereDate('ngay_dat', now()->format('Y-m-d'))->count();
        $revenuePerDay = DonHang::whereDate('ngay_dat', now()->format('Y-m-d'))->sum('tong_tien');

        $donHangLastDay = DonHang::whereDate('ngay_dat', now()->subDays(1)->format('Y-m-d'))->count();
        $revenueLastDay = DonHang::whereDate('ngay_dat', now()->subDays(1)->format('Y-m-d'))->sum('tong_tien');

        $customer = User::where('role', 'user')->whereDate('created_at', now()->format('Y-m-d'))->count();
        $customerLastDay = User::where('role', 'user')->whereDate('created_at', now()->subDays(1)->format('Y-m-d'))->count();

        $product = SanPham::where('trang_thai', 1)->sum('so_luong_ton');
        $productLastDay = SanPham::where('trang_thai', 1)->whereDate('created_at', '<=', now()->subDays(1)->format('Y-m-d'))->sum('so_luong_ton');

        if ($donHangLastDay > 0) {
            $percentDonHang = round(($donHangPerDay - $donHangLastDay) / $donHangLastDay * 100, 2);
        } else {
            $percentDonHang = $donHangPerDay > 0 ? 100 : 0;
        }

        if ($revenueLastDay > 0) {
            $percentRevenue = round(($revenuePerDay - $revenueLastDay) / $revenueLastDay * 100, 2);
        } else {
            $percentRevenue = $revenuePerDay > 0 ? 100 : 0;
        }

        if ($customerLastDay > 0) {
            $percentCustomer = round(($customer - $customerLastDay) / $customerLastDay * 100, 2);
        } else {
            $percentCustomer = $customer > 0 ? 100 : 0;
        }

        if ($productLastDay > 0) {
            $percentProduct = round(($product - $productLastDay) / $productLastDay * 100, 2);
        } else {
            $percentProduct = $product > 0 ? 100 : 0;
        }

        $revenues = $this->calculateRevenueLast7Days();

        return view('admin.dashboard', compact(
            'pageTitle',
            'pageSubtitle',
            'breadcrumbs',
            'donHangs',
            'donHangPerDay',
            'revenuePerDay',
            'customer',
            'product',
            'donHangLastDay',
            'revenueLastDay',
            'percentDonHang',
            'percentRevenue',
            'percentCustomer',
            'percentProduct',
            'revenues'
        ));
    }

    public function calculateRevenueLast7Days()
    {
        $revenues = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $day = $date->format('l');
            $revenue = DonHang::whereDate('ngay_dat', $date->format('Y-m-d'))->sum('tong_tien');

            $revenues[] = [
                'day' => $day,
                'date' => $date->format('Y-m-d'),
                'revenue' => $revenue ?: 0,
            ];
        }

        return $revenues;
    }

    public function taikhoan()
    {
        return redirect()->route('admin.taikhoan');
    }

    public function sanpham()
    {
        return redirect()->route('admin.sanpham');
    }

    public function donhang()
    {
        return redirect()->route('admin.donhang');
    }

    public function danhmuc()
    {
        return redirect()->route('admin.danhmuc');
    }

    public function khachhang()
    {
        return redirect()->route('admin.khachhang');
    }

    public function voucher()
    {
        return redirect()->route('admin.voucher');
    }

    public function baocao()
    {
        return redirect()->route('admin.baocao');
    }
}
