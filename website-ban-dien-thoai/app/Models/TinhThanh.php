<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TinhThanh extends Model
{
    protected $table = 'tinhthanh'; // tên bảng
    public $timestamps = false;     // bảng không có cột created_at, updated_at

    protected $fillable = ['ten_tinh'];

    public function phuongXas()
    {
        return $this->hasMany(PhuongXa::class, 'ma_tinh', 'id');
    }
}
