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
        'phuong_thuc_hoan',
        'stk_nguoi_nhan',
        'ngay_yeu_cau',
        'ngay_hoan_tra',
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
        return $this->trang_thai === 'pending';
    }

    public function isRefunded()
    {
        return $this->trang_thai === 'refunded';
    }
    public function nguoiHoan()
    {
        return $this->belongsTo(User::class, 'nguoi_hoan_id');
    }
}
