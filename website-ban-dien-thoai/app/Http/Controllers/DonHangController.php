<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\HoanTraDonHang;
use App\Models\User;
use App\Models\TinhThanh; // ✅ THÊM
use App\Models\PhuongXa; // ✅ THÊM
use App\Events\TrangThaiDonHangUpdated; // ✅ THÊM SỰ KIỆN

class DonHangController extends Controller
{
    // ===================== ADMIN =====================

    public function index(Request $request)
    {
        $query = DonHang::with('hoanTra')->latest();
        $tinhs = TinhThanh::all(); // Lấy danh sách tỉnh/thành phố
        $phuongXas = PhuongXa::all(); // Lấy danh sách phường/xã
        $trangthai2 = HoanTraDonHang::with('trang_thai')->latest();
        if ($request->filled('ma_don')) {
            $query->where('ma_don_hang', 'like', '%' . $request->ma_don . '%');
        }

        // Lọc theo tháng - dạng 'YYYY-MM'
        if ($request->filled('thang_nam')) {
            try {
                $thangNam = \Carbon\Carbon::createFromFormat('m-Y', $request->thang_nam);
                $query->whereMonth('ngay_dat', $thangNam->month)
                    ->whereYear('ngay_dat', $thangNam->year);
            } catch (\Exception $e) {
                // Không xử lý nếu định dạng sai
            }
        }
        if ($request->has('loc')) {
            switch ($request->loc) {
                case 'cho_xu_ly':
                    $query->whereIn('trang_thai', ['pending', 'confirmed']);
                    break;

                case 'dang_giao':
                    $query->where('trang_thai', 'shipping');
                    break;

                case 'hoan_thanh':
                    $query->where('trang_thai', 'completed');
                    break;

                case 'huy':
                    $query->where(function ($q) {
                        $q->whereIn('trang_thai', ['cancelled', 'failed'])
                            ->orWhereHas('hoanTra', function ($q2) {
                                $q2->where('trang_thai', 'da_hoan_tra');
                            });
                    });
                    break;

                case 'hoan_tra':
                    $query->whereHas('hoanTra', function ($q) {
                        $q->where('trang_thai', 'cho_xu_ly');
                    });
                    break;

                case 'da_hoan':
                    $query->whereHas('hoanTra', function ($q) {
                        $q->where('trang_thai', 'da_hoan_tra');
                    });
                    break;
            }
        }

        if ($trang_thai = $request->trang_thai) {
            switch ($trang_thai) {
                case 'cho_lay_hang':
                    $query->where('trang_thai', 'pending');
                    break;
                case 'da_xu_ly':
                    $query->where('trang_thai', 'completed');
                    break;
                case 'van_chuyen':
                    $query->where('trang_thai', 'shipping');
                    break;
                case 'tra_hoan':
                    // SỬA ĐOẠN NÀY
                    $query->whereHas('hoanTra', function ($q) {
                        $q->whereIn('trang_thai', ['cho_xu_ly', 'da_hoan_tra', 'tu_choi']);
                    });
                    break;
            }
        }
        if ($request->filled('ma')) {
            $query->where('ma_don_hang', 'like', '%' . $request->ma . '%');
        }

        if ($request->filled('thang')) {
            $query->whereMonth('ngay_dat', $request->thang);
        }

        $donHangs = $query->paginate(20);
        $users = User::whereIn('role', ['admin', 'client'])->get();
        return view('admin.donhang.index', compact('donHangs', 'users', 'tinhs', 'phuongXas', 'trangthai2'));
    }


    public function show($id)
    {
        $donHang = DonHang::with('chiTiet')->findOrFail($id);

        // Nếu không phải admin thì chỉ cho xem đơn hàng của chính mình
        if (auth()->user()->role !== 'admin' && $donHang->user_id !== auth()->id()) {
            abort(403, 'Bạn không có quyền xem đơn hàng này.');
        }

        // Load các mối quan hệ phụ
        foreach ($donHang->chiTiet as $ct) {
            $ct->load('variant.color', 'variant.size', 'sanPham');
        }

        return view('admin.donhang.show', compact('donHang'));
    }


    public function xacNhan($id)
    {
        $donHang = DonHang::findOrFail($id);

        if ($donHang->trang_thai !== 'pending') {
            return back()->with('error', 'Không thể xác nhận đơn hàng này.');
        }

        $donHang->update([
            'trang_thai' => 'confirmed',
            'ngay_xac_nhan' => now(),
        ]);
        // Gửi sự kiện cập nhật trạng thái đơn hàng
        event(new TrangThaiDonHangUpdated($donHang));
        return back()->with('success', 'Đã xác nhận đơn hàng.');
    }

    public function giaoHang($id)
    {
        $donHang = DonHang::findOrFail($id);

        if ($donHang->trang_thai !== 'confirmed') {
            return back()->with('error', 'Chỉ có thể giao hàng với đơn đã xác nhận.');
        }

        $donHang->update([
            'trang_thai' => 'shipping',
            'ngay_giao_hang' => now(),
        ]);
        // Gửi sự kiện cập nhật trạng thái đơn hàng
        event(new TrangThaiDonHangUpdated($donHang));


        return back()->with('success', 'Đơn hàng đang được giao.');
    }

    public function hoanThanh($id)
    {
        $donHang = DonHang::findOrFail($id);

        if ($donHang->trang_thai !== 'shipping') {
            return back()->with('error', 'Chỉ có thể hoàn thành đơn đang giao.');
        }

        $donHang->update([
            'trang_thai' => 'completed',
            'ngay_hoan_thanh' => now(),
        ]);
        // Gửi sự kiện cập nhật trạng thái đơn hàng
        event(new TrangThaiDonHangUpdated($donHang));

        return back()->with('success', 'Đơn hàng đã hoàn thành.');
    }

    public function traHang($id)
    {
        $donHang = DonHang::findOrFail($id);

        if ($donHang->trang_thai !== 'shipping') {
            return back()->with('error', 'Chỉ xử lý trả hàng khi đơn đang giao.');
        }

        // Tăng số lần thất bại
        $donHang->so_lan_giao_that_bai += 1;

        if ($donHang->so_lan_giao_that_bai >= 2) {
            // Quá 2 lần -> Trả về kho
            $donHang->trang_thai = 'returned';
        } else {
            // Chỉ thất bại 1 lần -> vẫn cho phép giao lại
            $donHang->trang_thai = 'confirmed'; // quay về trạng thái đã xác nhận
        }

        $donHang->save();
        // Gửi sự kiện cập nhật trạng thái đơn hàng
        event(new TrangThaiDonHangUpdated($donHang));

        return back()->with('success', 'Xử lý trạng thái giao hàng thất bại thành công.');
    }



    public function huyDon($id)
    {
        $donHang = DonHang::findOrFail($id);

        // Chỉ được hủy nếu chưa giao hàng
        if (!in_array($donHang->trang_thai, ['pending', 'confirmed'])) {
            return back()->with('error', 'Không thể hủy đơn hàng ở trạng thái hiện tại.');
        }

        $donHang->update(['trang_thai' => 'cancelled']);
        // Gửi sự kiện cập nhật trạng thái đơn hàng
        event(new TrangThaiDonHangUpdated($donHang));

        return back()->with('success', 'Đã hủy đơn hàng.');
    }
    public function nhanVeKho($id)
    {
        $donHang = DonHang::findOrFail($id);

        if ($donHang->trang_thai !== 'failed') {
            return back()->with('error', 'Chỉ có thể nhận về kho khi đơn ở trạng thái giao hàng thất bại.');
        }

        $donHang->update([
            'trang_thai' => 'failed_returned',
            'updated_at' => now(),
        ]);
        // Gửi sự kiện cập nhật trạng thái đơn hàng
        event(new TrangThaiDonHangUpdated($donHang));

        return back()->with('success', 'Đơn hàng đã được chuyển về kho.');
    }



    public function destroy($id)
    {
        $donHang = DonHang::findOrFail($id);
        $donHang->delete();

        return redirect()->route('don-hang.index')->with('success', 'Đã xóa đơn hàng.');
    }
    public function giaoThatBai($id)
    {
        $donHang = DonHang::findOrFail($id);

        if ($donHang->trang_thai !== 'shipping') {
            return back()->with('error', 'Chỉ có thể đánh dấu thất bại khi đang giao hàng.');
        }

        $soLan = $donHang->so_lan_giao_that_bai + 1;

        if ($soLan >= 2) {
            $donHang->update([
                'trang_thai' => 'returned',
                'so_lan_giao_that_bai' => $soLan,
            ]);
            // Tùy chọn: gọi hàm chuyển về kho ở đây
            event(new TrangThaiDonHangUpdated($donHang));
            return back()->with('error', 'Đã quá 2 lần giao thất bại. Đơn hàng đã chuyển về kho.');
        }

        $donHang->update([
            'so_lan_giao_that_bai' => $soLan,
        ]);
        // Gửi sự kiện cập nhật trạng thái đơn hàng
        event(new TrangThaiDonHangUpdated($donHang));

        return back()->with('error', 'Đã ghi nhận giao hàng thất bại lần ' . $soLan);
    }


    // ===================== CLIENT =====================

    public function clientIndex(Request $request)
    {
        $query = DonHang::with([
            'hoanTra',
            'chiTiet.sanPham',          // Thêm dòng này
            'chiTiet.variant.color',    // Thêm dòng này
            'chiTiet.variant.size'      // Thêm dòng này
        ])
            ->where('user_id', Auth::id())
            ->latest();

        if ($request->has('loc')) {
            switch ($request->loc) {
                case 'cho_xu_ly':
                    $query->whereIn('trang_thai', ['pending', 'confirmed']);
                    break;

                case 'dang_giao':
                    $query->where('trang_thai', 'shipping');
                    break;

                case 'hoan_thanh':
                    $query->where('trang_thai', 'completed');
                    break;

                case 'huy':
                    $query->where(function ($q) {
                        $q->whereIn('trang_thai', ['cancelled', 'failed'])
                            ->orWhereHas('hoanTra', function ($q2) {
                                $q2->where('trang_thai', 'da_hoan_tra');
                            });
                    });
                    break;

                case 'hoan_tra':
                    $query->whereHas('hoanTra', function ($q) {
                        $q->where('trang_thai', 'cho_xu_ly');
                    });
                    break;

                case 'da_hoan':
                    $query->whereHas('hoanTra', function ($q) {
                        $q->where('trang_thai', 'da_hoan_tra');
                    });
                    break;
            }
        }

        // Lọc theo mã đơn hàng
        if ($request->filled('ma_don')) {
            $query->where('ma_don_hang', 'like', '%' . $request->ma_don . '%');
        }

        // Lọc theo tháng - dạng 'YYYY-MM'
        if ($request->filled('thang_nam')) {
            try {
                $thangNam = \Carbon\Carbon::createFromFormat('Y-m', $request->thang_nam);
                $query->whereMonth('ngay_dat', $thangNam->month)
                    ->whereYear('ngay_dat', $thangNam->year);
            } catch (\Exception $e) {
                // Không xử lý nếu định dạng sai
            }
        }


        $donHangs = $query->paginate(20);
        $users = User::whereIn('role', ['admin', 'client'])->get();
        return view('client.donhang.index', compact('donHangs', 'users'));
    }

    public function clientShow($id)
    {
        $donHang = DonHang::where('user_id', Auth::id())
            ->with('chiTiet')
            ->findOrFail($id);

        // load từng chi tiết thủ công để test
        foreach ($donHang->chiTiet as $ct) {
            $ct->load('variant.color', 'variant.size', 'sanPham');
        }


        return view('client.donhang.show', compact('donHang'));
    }

    public function hoanThanhClient($id)
    {
        $donHang = DonHang::where('user_id', Auth::id())
            ->where('trang_thai', 'shipping')
            ->findOrFail($id);

        $donHang->update([
            'trang_thai' => 'completed',
            'ngay_hoan_thanh' => now(),
        ]);
        // Gửi sự kiện cập nhật trạng thái đơn hàng
        event(new TrangThaiDonHangUpdated($donHang));

        return back()->with('success', 'Đã xác nhận đã nhận hàng.');
    }

    public function huyClient($id)
    {
        $donHang = DonHang::where('user_id', Auth::id())->findOrFail($id);

        if ($donHang->trang_thai !== 'pending') {
            return back()->with('error', 'Chỉ có thể hủy đơn hàng đang chờ xác nhận.');
        }

        $donHang->update(['trang_thai' => 'cancelled']);
        // Gửi sự kiện cập nhật trạng thái đơn hàng
        event(new TrangThaiDonHangUpdated($donHang));
        return back()->with('success', 'Đơn hàng đã được hủy.');
    }
    public function khieuNaiTraHangClient($id, Request $request)
    {
        $donHang = DonHang::where('user_id', Auth::id())
            ->where('trang_thai', 'shipping')
            ->findOrFail($id);

        $donHang->update([
            'trang_thai' => 'complaint',
            'ly_do_khieu_nai' => $request->ly_do ?? 'Không rõ',
            'ngay_khieu_nai' => now(),
        ]);
        // Gửi sự kiện cập nhật trạng thái đơn hàng
        event(new TrangThaiDonHangUpdated($donHang));

        return back()->with('success', 'Đã ghi nhận khiếu nại. Bộ phận hỗ trợ sẽ xử lý sớm nhất.');
    }
    public function hoanTien($id, Request $request)
    {
        $donHang = DonHang::with('hoanTra')->findOrFail($id);

        if (!$donHang->hoanTra || $donHang->hoanTra->trang_thai !== 'cho_xu_ly') {
            return back()->with('error', 'Không thể hoàn tiền. Yêu cầu không hợp lệ hoặc đã xử lý.');
        }

        $request->validate([
            'nguoi_hoan_id' => 'required|exists:users,id',
            'thoi_gian_hoan' => 'nullable|date',
        ]);

        $donHang->update([
            'trang_thai' => 'failed',
            'ngay_hoan_tien' => $request->thoi_gian_hoan ?? now(),
        ]);

        $donHang->hoanTra()->update([
            'trang_thai' => 'da_hoan_tra',
            'ngay_hoan_tra' => $request->thoi_gian_hoan ?? now(),
            'nguoi_hoan_id' => $request->nguoi_hoan_id,
        ]);
        // Gửi sự kiện cập nhật trạng thái đơn hàng
        event(new TrangThaiDonHangUpdated($donHang));

        return back()->with('success', 'Đã xử lý hoàn tiền thành công.');
    }

    public function tuChoiHoanTien($donHangId)
    {
        $donHang = DonHang::with('hoanTra')->findOrFail($donHangId);

        if (!$donHang->hoanTra || $donHang->hoanTra->trang_thai !== 'pending') {
            return back()->with('error', 'Yêu cầu không hợp lệ.');
        }

        $donHang->hoanTra->update([
            'trang_thai' => 'rejected',
            'updated_at' => now()
        ]);
        // Gửi sự kiện cập nhật trạng thái đơn hàng
        event(new TrangThaiDonHangUpdated($donHang));

        return back()->with('success', 'Đã từ chối hoàn tiền đơn hàng #' . $donHang->ma_don_hang);
    }



    public function xacNhanHoanThanh($id)
    {
        $donHang = DonHang::findOrFail($id);
        if ($donHang->trang_thai === 'shipping') {
            $donHang->update([
                'trang_thai' => 'completed',
                'ngay_hoan_thanh' => now(),
            ]);
        }

        // Gửi sự kiện cập nhật trạng thái đơn hàng
        event(new TrangThaiDonHangUpdated($donHang));

        return redirect()->back()->with('success', 'Xác nhận hoàn thành thành công!');
    }
    public function formKhieuNai($id)
    {
        $donHang = DonHang::findOrFail($id);
        return view('client.donhang.khieunai', compact('donHang'));
    }
    public function submitKhieuNai(Request $request, $id)
    {
        $request->validate([
            'ly_do_khieu_nai' => 'required|string|max:255',
            'phuong_thuc_hoan' => 'nullable|string|max:50',
            'stk_nguoi_nhan' => 'nullable|string|max:50',
        ]);

        $donHang = DonHang::findOrFail($id);
        $donHang->update([
            'trang_thai' => 'failed',
            'ly_do_khieu_nai' => $request->ly_do_khieu_nai,
            'ngay_khieu_nai' => now(),
            'phuong_thuc_hoan' => $request->phuong_thuc_hoan,
            'stk_nguoi_nhan' => $request->stk_nguoi_nhan,
            'ngay_hoan_tien' => now(), // Nếu bạn muốn auto xử lý
        ]);

        return redirect()->route('client.donhang.show', $id)->with('success', 'Khiếu nại đã được gửi.');
    }
    public function getProductsForReview($id)
    {
        $donHang = DonHang::with('chiTiet.sanPham')->findOrFail($id);

        $products = $donHang->chiTiet->map(function ($chiTiet) {
            return [
                'id' => $chiTiet->sanPham->id,
                'ten_san_pham' => $chiTiet->sanPham->ten_san_pham,
            ];
        });

        return response()->json(['products' => $products]);
    }
}
