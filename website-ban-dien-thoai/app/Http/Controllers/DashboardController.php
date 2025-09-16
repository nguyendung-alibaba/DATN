<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use App\Models\HoanTraDonHang;
use App\Models\SanPham;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\ChiTietDonHang;
use App\Models\DonHangChiTiet;

class DashboardController extends Controller
{

    public function index()
    {
        // Các dữ liệu hiện tại
        $choLayHang   = DonHang::whereIn('trang_thai', ['confirmed', 'pending'])->count();
        $daXuLy       = DonHang::where('trang_thai', 'completed')->count();
        $donTraHoan   = HoanTraDonHang::whereIn('trang_thai', ['cho_xu_ly', 'da_hoan_tra', 'tu_choi'])->count();
        $vanChuyen    = DonHang::where('trang_thai', 'shipping')->count();

        // Doanh thu theo tháng trong 6 tháng gần nhất
        $doanhThuTheoThang = DonHang::selectRaw("DATE_FORMAT(ngay_dat, '%Y-%m') as thang, SUM(thanh_toan) as tong")
            ->where('trang_thai', 'completed')
            ->groupBy('thang')
            ->orderBy('thang')
            ->pluck('tong', 'thang');


        // Truyền ra dạng mảng cho view
        $labels = $doanhThuTheoThang->keys()->toArray();     // ['2025-05', '2025-06', ...]
        $data = $doanhThuTheoThang->values()->toArray();     // [1000000, 2500000, ...]

        $topSanPham = DonHangChiTiet::selectRaw('product_id, SUM(so_luong) as tong_ban')
            ->groupBy('product_id')
            ->orderByDesc('tong_ban')
            ->take(5)
            ->with('sanPham')
            ->get();

        $labelsTopSp = $topSanPham->pluck('sanPham.ten_san_pham');
        $dataTopSp = $topSanPham->pluck('tong_ban');
        return view('admin.dashboard', [
            // các thống kê khác
            'choLayHang' => $choLayHang,
            'daXuLy' => $daXuLy,
            'donTraHoan' => $donTraHoan,
            'vanChuyen' => $vanChuyen,

            // phân tích
            'tongDoanhThu' => $doanhThuTheoThang->sum(),
            'doanhThuTheoThang' => $doanhThuTheoThang,
            'luotTruyCap' => 0, // nếu bạn chưa có hệ thống log truy cập thì để 0
            'productClicks' => 0,
            'tongDonHang' => DonHang::where('trang_thai', 'completed')->count(),
            'tiLeChuyenDoi' => 0,

            // dữ liệu cho biểu đồ
            'labels' => $labels,
            'data' => $data,
            'labelsTopSp' => $labelsTopSp,
            'dataTopSp' => $dataTopSp,
        ]);
    }
}
