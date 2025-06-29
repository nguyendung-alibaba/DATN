<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class DonHang extends Model
{
    use HasFactory;

    protected $table = 'don_hang';
    protected $primaryKey = 'id';

    protected $fillable = [
        'ma_don_hang',
        'user_id',
        'ten_nguoi_nhan',
        'email',
        'so_dien_thoai',
        'dia_chi',
        'ghi_chu',
        'tong_tien',
        'giam_gia',
        'thanh_toan',
        'phuong_thuc_thanh_toan',
        'trang_thai',
        'ma_giam_gia',
        'ngay_dat',
        'ngay_xac_nhan',
        'ngay_giao_hang',
        'ngay_hoan_thanh',
    ];

    protected $casts = [
        'tong_tien' => 'decimal:0',
        'giam_gia' => 'decimal:0',
        'thanh_toan' => 'decimal:0',
        'ngay_dat' => 'datetime',
        'ngay_xac_nhan' => 'datetime',
        'ngay_giao_hang' => 'datetime',
        'ngay_hoan_thanh' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function chiTiet()
    {
        return $this->hasMany(DonHangChiTiet::class, 'don_hang_id');
    }

    public function voucher()
    {
        return $this->belongsTo(MaGiamGia::class, 'ma_giam_gia', 'ma_code');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('trang_thai', 'pending');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('trang_thai', 'confirmed');
    }

    public function scopeCompleted($query)
    {
        return $query->where('trang_thai', 'completed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('trang_thai', 'cancelled');
    }

    // Accessors
    public function getTrangThaiTextAttribute()
    {
        $statusMap = [
            'pending' => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'processing' => 'Đang xử lý',
            'shipping' => 'Đang giao hàng',
            'delivered' => 'Đã giao hàng',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
            'failed' => 'Thất bại'
        ];

        return $statusMap[$this->trang_thai] ?? 'Không xác định';
    }

    public function getPhuongThucThanhToanTextAttribute()
    {
        $methodMap = [
            'cod' => 'Thanh toán khi nhận hàng (COD)',
            'vnpay' => 'Thanh toán qua VNPay',
            'bank' => 'Chuyển khoản ngân hàng',
            'credit_card' => 'Thẻ tín dụng'
        ];

        return $methodMap[$this->phuong_thuc_thanh_toan] ?? 'Không xác định';
    }

    public function getTongTienFormattedAttribute()
    {
        return number_format($this->tong_tien, 0, ',', '.') . '₫';
    }

    public function getGiamGiaFormattedAttribute()
    {
        return number_format($this->giam_gia, 0, ',', '.') . '₫';
    }

    public function getThanhToanFormattedAttribute()
    {
        return number_format($this->thanh_toan, 0, ',', '.') . '₫';
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('trang_thai', $status);
    }

    public function scopeByPaymentMethod($query, $method)
    {
        return $query->where('phuong_thuc_thanh_toan', $method);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('ngay_dat', [$startDate, $endDate]);
    }

    // Helper methods
    public function canCancel()
    {
        return in_array($this->trang_thai, ['pending', 'confirmed']);
    }

    public function isCompleted()
    {
        return $this->trang_thai === 'completed';
    }

    public function isPending()
    {
        return $this->trang_thai === 'pending';
    }

    public function isConfirmed()
    {
        return $this->trang_thai === 'confirmed';
    }
}
