<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DonHang;
use App\Models\HoanTraDonHang;
use App\Models\SanPham;
use App\Models\DonHangChiTiet;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; // Cần thiết cho các truy vấn DB::raw
use Illuminate\Support\Facades\Log; // Để ghi log lỗi nếu có

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Lấy và phân tích ngày tháng từ request
        // Input type="date" gửi về định dạng YYYY-MM-DD
        $tuNgay = $request->input('tu_ngay');
        $denNgay = $request->input('den_ngay');
        $parsedTuNgay = null;
        $parsedDenNgay = null;

        if ($tuNgay) {
            try {
                // Parse ngày bắt đầu, lấy từ đầu ngày
                $parsedTuNgay = Carbon::createFromFormat('Y-m-d', $tuNgay)->startOfDay();
            } catch (\InvalidArgumentException $e) {
                // Ghi log lỗi và trả về thông báo cho người dùng
                Log::error("Lỗi parse 'tu_ngay': " . $e->getMessage() . " - Giá trị: " . $tuNgay);
                return redirect()->back()->withErrors(['tu_ngay' => 'Ngày bắt đầu không hợp lệ. Vui lòng sử dụng định dạng YYYY-MM-DD.']);
            }
        }

        if ($denNgay) {
            try {
                // Parse ngày kết thúc, lấy đến cuối ngày
                $parsedDenNgay = Carbon::createFromFormat('Y-m-d', $denNgay)->endOfDay();
            } catch (\InvalidArgumentException $e) {
                // Ghi log lỗi và trả về thông báo cho người dùng
                Log::error("Lỗi parse 'den_ngay': " . $e->getMessage() . " - Giá trị: " . $denNgay);
                return redirect()->back()->withErrors(['den_ngay' => 'Ngày kết thúc không hợp lệ. Vui lòng sử dụng định dạng YYYY-MM-DD.']);
            }
        }

        // 2. Truy vấn cơ bản cho đơn hàng đã hoàn thành (có áp dụng bộ lọc ngày)
        $queryCompletedOrders = DonHang::where('trang_thai', 'completed');
        if ($parsedTuNgay && $parsedDenNgay) {
            $queryCompletedOrders->whereBetween('ngay_dat', [$parsedTuNgay, $parsedDenNgay]);
        }

        // 3. Thống kê trạng thái đơn hàng (Các chỉ số tức thời, không theo bộ lọc ngày, trừ 'Đã xử lý')
        $choLayHang = DonHang::whereIn('trang_thai', ['confirmed', 'pending'])->count();
        $daXuLy = (clone $queryCompletedOrders)->count(); // Số lượng đơn đã xử lý trong khoảng thời gian lọc
        $donTraHoan = HoanTraDonHang::whereIn('trang_thai', ['cho_xu_ly', 'da_hoan_tra', 'tu_choi'])->count();
        $vanChuyen = DonHang::where('trang_thai', 'shipping')->count();

        // 4. Tổng doanh thu trong khoảng thời gian đã lọc
        $tongDoanhThu = (clone $queryCompletedOrders)->sum('thanh_toan');

        // 5. Doanh thu theo tháng (dựa trên các đơn hàng đã lọc)
        $doanhThuTheoThang = (clone $queryCompletedOrders)
            ->selectRaw("DATE_FORMAT(ngay_dat, '%Y-%m') as thang, SUM(thanh_toan) as tong")
            ->groupBy('thang')
            ->orderBy('thang')
            ->pluck('tong', 'thang');

        // 6. Danh sách đơn hàng chi tiết (dựa trên các đơn hàng đã lọc)
        $donHangChiTiet = (clone $queryCompletedOrders)
            ->select('id','email','ma_don_hang', 'ten_nguoi_nhan' ,'thanh_toan', 'ngay_dat')
            ->orderByDesc('ngay_dat')
            ->get()
            ->map(function ($don) {
                // Do 'ngay_dat' đã được cast thành 'datetime' trong model DonHang,
                // $don->ngay_dat đã là một đối tượng Carbon.
                // Chỉ cần định dạng nó cho hiển thị.
                // Thêm try-catch như một lớp bảo vệ cuối cùng nếu có dữ liệu bị hỏng trong DB
                try {
                    return [
                        'id' => $don->id,
                        'email' => $don->email,
                        'ma_don_hang' => $don->ma_don_hang,
                        'ten_nguoi_nhan' => $don->ten_nguoi_nhan, // Thêm tên người nhận
                        'thanh_toan' => $don->thanh_toan,
                        'ngay_dat' => $don->ngay_dat->format('d/m/Y H:i')
                    ];
                } catch (\Exception $e) {
                    Log::error("Lỗi định dạng ngay_dat cho đơn hàng " . $don->ma_don_hang . ": " . $e->getMessage() . " - Giá trị gốc: " . (is_object($don->ngay_dat) ? $don->ngay_dat->toDateTimeString() : $don->ngay_dat));
                    return [
                        'id' => $don->id,
                        'ma_don_hang' => $don->ma_don_hang,
                        'ten_nguoi_nhan' => $don->ten_nguoi_nhan, // Thêm tên người nhận
                        'email' => $don->email,
                        'thanh_toan' => $don->thanh_toan,
                        'ngay_dat' => 'Lỗi định dạng ngày', // Giá trị mặc định khi lỗi
                    ];
                }
            });

        // 7. Top sản phẩm bán chạy (dựa trên các đơn hàng đã lọc)
        $sanPhamBanChayQuery = DonHangChiTiet::join('don_hang', 'don_hang_chi_tiet.don_hang_id', '=', 'don_hang.id')
            ->where('don_hang.trang_thai', 'completed');

        if ($parsedTuNgay && $parsedDenNgay) {
            $sanPhamBanChayQuery->whereBetween('don_hang.ngay_dat', [$parsedTuNgay, $parsedDenNgay]);
        }

        $sanPhamBanChay = $sanPhamBanChayQuery
            ->selectRaw('don_hang_chi_tiet.product_id, SUM(don_hang_chi_tiet.so_luong) as tong_ban')
            ->groupBy('don_hang_chi_tiet.product_id')
            ->orderByDesc('tong_ban')
            ->take(5)
            ->with('sanPham')
            ->get();

        $labelsTopSp = $sanPhamBanChay->pluck('sanPham.ten_san_pham');
        $dataTopSp = $sanPhamBanChay->pluck('tong_ban');

        // 8. Sản phẩm sắp hết hàng (Không lọc theo ngày, vì là trạng thái tồn kho hiện tại)
        $sapHetHang = SanPham::where('so_luong_ton', '<', 100)->where('so_luong_ton', '>', 0)->orderBy('so_luong_ton')->get();

        // 9. Sản phẩm đã hết hàng (Không lọc theo ngày)
        $hetHang = SanPham::where('so_luong_ton', '=', 0)->orderBy('so_luong_ton')->get();

        // 10. Các chỉ số khác (giữ nguyên placeholder)
        $luotTruyCap = 0;
        $productClicks = 0;
        $tongDonHang = (clone $queryCompletedOrders)->count(); // Tổng đơn hàng đã hoàn thành trong khoảng lọc
        $tiLeChuyenDoi = ($luotTruyCap > 0) ? ($tongDonHang / $luotTruyCap) * 100 : 0;

        // 11. Chuẩn bị dữ liệu cho biểu đồ doanh thu theo ngày (từ ThongKeController)
        // Lưu ý: Sử dụng 'ngay_dat' thay vì 'created_at' để nhất quán với DonHang model
        $doanhThuTheoNgayQuery = DonHang::select(DB::raw('DATE(ngay_dat) as ngay'), DB::raw('SUM(thanh_toan) as tong_tien'))
            ->where('trang_thai', 'completed');

        if ($parsedTuNgay && $parsedDenNgay) {
            $doanhThuTheoNgayQuery->whereBetween('ngay_dat', [$parsedTuNgay, $parsedDenNgay]);
        }

        $doanhThuTheoNgay = $doanhThuTheoNgayQuery
            ->groupBy('ngay')
            ->orderBy('ngay')
            ->get();

        $labelsDoanhThuNgay = $doanhThuTheoNgay->pluck('ngay')->toArray();
        $dataDoanhThuNgay = $doanhThuTheoNgay->pluck('tong_tien')->toArray();


        // 12. Truyền dữ liệu đến view
        return view('admin.dashboard', [
            'tuNgay' => $tuNgay, // Truyền lại giá trị thô để giữ trên form
            'denNgay' => $denNgay, // Truyền lại giá trị thô để giữ trên form

            'choLayHang' => $choLayHang,
            'daXuLy' => $daXuLy,
            'donTraHoan' => $donTraHoan,
            'vanChuyen' => $vanChuyen,

            'tongDoanhThu' => $tongDoanhThu,
            'luotTruyCap' => $luotTruyCap,
            'productClicks' => $productClicks,
            'tongDonHang' => $tongDonHang,
            'tiLeChuyenDoi' => $tiLeChuyenDoi,

            'doanhThuTheoThang' => $doanhThuTheoThang, // Dữ liệu cho biểu đồ tháng
            'labelsDoanhThuNgay' => $labelsDoanhThuNgay, // Dữ liệu cho biểu đồ ngày
            'dataDoanhThuNgay' => $dataDoanhThuNgay, // Dữ liệu cho biểu đồ ngày

            'sanPhamBanChay' => $sanPhamBanChay, // Top 5 sản phẩm bán chạy
            'labelsTopSp' => $labelsTopSp, // Labels cho top sản phẩm
            'dataTopSp' => $dataTopSp, // Data cho top sản phẩm

            'donHangChiTiet' => $donHangChiTiet, // Chi tiết đơn hàng
            'sapHetHang' => $sapHetHang, // Sản phẩm sắp hết hàng
            'hetHang' => $hetHang, // Sản phẩm đã hết hàng
        ]);
    }

    // Phương thức export (giữ lại từ ThongKeController)
    public function export(Request $request)
    {
        // Logic xuất báo cáo (ví dụ: Excel/PDF)
        // Bạn có thể tích hợp Laravel Excel tại đây
        return back()->with('success', 'Chức năng xuất báo cáo đang được phát triển!');
    }
    public function show($id)
    {
        // Hiển thị chi tiết dashboard cho một đơn hàng cụ thể
        $donHang = DonHang::findOrFail($id);
        return view('admin.donhang.show', compact('donHang'));
    }
}
