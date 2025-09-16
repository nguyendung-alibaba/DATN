<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DonHang;
use App\Models\DonHangChiTiet;
use App\Models\SanPham;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ThongKeController extends Controller
{
    public function index(Request $request)
    {
        $tuNgay = $request->input('tu_ngay');
        $denNgay = $request->input('den_ngay');

        $query = DonHang::with('chiTiet')->where('trang_thai', 'completed');

        if ($tuNgay && $denNgay) {
            $query->whereBetween('created_at', [$tuNgay, Carbon::parse($denNgay)->endOfDay()]);
        }

        $donHangs = $query->get();
        $tongDoanhThu = $donHangs->sum('tong_tien');

        $thongTinDon = $donHangs->map(function ($don) {
            return [
                'ma_don_hang' => $don->ma_don_hang,
                'ngay_dat' => $don->created_at->format('d/m/Y H:i'),
                'tong_tien' => $don->tong_tien,
            ];
        });

        // Biểu đồ doanh thu theo ngày
        $doanhThuTheoNgay = DB::table('don_hang')
            ->select(DB::raw('DATE(created_at) as ngay'), DB::raw('SUM(tong_tien) as tong_tien'))
            ->where('trang_thai', 'completed')
            ->when($tuNgay, fn($q) => $q->whereDate('created_at', '>=', $tuNgay))
            ->when($denNgay, fn($q) => $q->whereDate('created_at', '<=', $denNgay))
            ->groupBy('ngay')
            ->orderBy('ngay')
            ->get();

        $labels = $doanhThuTheoNgay->pluck('ngay')->toArray();
        $data = $doanhThuTheoNgay->pluck('tong_tien')->toArray();

        $sanPhamBanChay = DonHangChiTiet::select('product_id', DB::raw('SUM(so_luong) as tong_ban'))
            ->join('don_hang', 'don_hang.id', '=', 'don_hang_chi_tiet.don_hang_id')
            ->where('don_hang.trang_thai', 'completed')
            ->groupBy('product_id')
            ->orderByDesc('tong_ban')
            ->with('sanPham')
            ->take(5)
            ->get();

        $sapHetHang = SanPham::where('so_luong_ton', '<', 200)->where('so_luong_ton', '>', 0)->orderBy('so_luong_ton')->get();
        $hetHang = SanPham::where('so_luong_ton', '=', 0)->orderBy('so_luong_ton')->get();
        return view('admin.thongke.index', compact(
            'tuNgay', 'denNgay',
            'tongDoanhThu',
            'thongTinDon',
            'sanPhamBanChay',
            'sapHetHang',
            'hetHang',
            'labels', 'data'
        ));
    }

    public function export(Request $request)
    {
        // Nếu muốn xuất file Excel/PDF, có thể tích hợp Laravel Excel tại đây
        return back()->with('success', 'Xuất báo cáo chưa được cài đặt!');
    }
}