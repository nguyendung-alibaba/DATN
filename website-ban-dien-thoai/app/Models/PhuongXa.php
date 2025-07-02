<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhuongXa extends Model
{
    protected $table = 'phuong_xa'; // tên bảng
    public $timestamps = false;

    protected $fillable = ['ten_phuong_xa', 'ma_tinh'];

    public function tinhThanh()
    {
        return $this->belongsTo(TinhThanh::class, 'ma_tinh', 'id');
    }
}
