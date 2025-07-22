<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CauHinhSanPham extends Model
{
    protected $table = 'cau_hinh_san_pham';

    protected $fillable = [
        'product_id',
        'man_hinh',
        'camera_sau',
        'camera_truoc',
        'chip',
        'ram',
        'rom',
        'dung_luong_pin',
        'he_dieu_hanh'
    ];

    public function sanpham()
    {
        return $this->belongsTo(SanPham::class, 'product_id');
    }
}