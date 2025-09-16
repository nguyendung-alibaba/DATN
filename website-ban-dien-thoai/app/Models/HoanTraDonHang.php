<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HoanTraDonHang extends Model
{
    use HasFactory;

    protected $table = 'hoan_tra_hang';

    protected $fillable = [
        'don_hang_id',
        'user_id',
        'ly_do',
        'trang_thai',
        'ly_do_tu_choi',
        'nguoi_hoan_id',
        'loai_hoan_tien', // Thêm trường này: 'wallet', 'bank', 'cash'
        'phuong_thuc_hoan',
        'stk_nguoi_nhan',
        'ten_chu_tai_khoan', // Thêm trường này: tên chủ tài khoản ngân hàng
        'hinh_anh_bill',
        'hinh_anh_minh_chung', // Thêm trường này: lưu đường dẫn ảnh dưới dạng JSON
        'ngay_yeu_cau',
        'ngay_hoan_tra',
        'so_nha_hoan_tra', // THÊM DÒNG NÀY
        'tinh_id_hoan_tra', // THÊM DÒNG NÀY
        'phuong_xa_id_hoan_tra',
        'ngay_cap_nhat',
    ];

    // Định nghĩa các kiểu dữ liệu cho các thuộc tính
    protected $casts = [
        'ngay_yeu_cau' => 'datetime',
        'ngay_hoan_tra' => 'datetime',
        'ngay_cap_nhat' => 'datetime', // Nếu bạn thêm cột này
        'hinh_anh_minh_chung' => 'array', // Tự động chuyển đổi JSON sang mảng PHP và ngược lại
    ];

    public function donHang()
    {
        return $this->belongsTo(DonHang::class, 'don_hang_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isRejected()
    {
        return $this->trang_thai === 'tu_choi';
    }

    public function isPending()
    {
        // Điều chỉnh trạng thái này nếu bạn sử dụng 'cho_xu_ly' thay vì 'pending'
        return $this->trang_thai === 'cho_xu_ly';
    }

    public function isRefunded()
    {
        // Điều chỉnh trạng thái này nếu bạn sử dụng 'da_hoan_tra' thay vì 'refunded'
        return $this->trang_thai === 'da_hoan_tra';
    }

    public function nguoiHoan()
    {
        return $this->belongsTo(User::class, 'nguoi_hoan_id');
    }
    public function tinhThanh()
    {
        return $this->belongsTo(TinhThanh::class, 'tinh_id_hoan_tra');
    }
    public function phuongXa()
    {
        return $this->belongsTo(PhuongXa::class, 'phuong_xa_id_hoan_tra');
    }
    public function getTrangThaiTextAttribute()
    {
        return match ($this->trang_thai) {
            'cho_xu_ly'   => 'Chờ xử lý',
            'dang_tra'    => 'Đang trả hàng',
            'da_hoan_tra' => 'Đã hoàn trả',
            'tu_choi'     => 'Đã từ chối',
            default       => 'Không rõ'
        };
    }

    public function getTrangThaiMauAttribute()
    {
        return match ($this->trang_thai) {
            'cho_xu_ly'   => 'warning',
            'dang_tra'    => 'info',
            'da_hoan_tra' => 'success',
            'tu_choi'     => 'danger',
            default       => 'secondary'
        };
    }
}
