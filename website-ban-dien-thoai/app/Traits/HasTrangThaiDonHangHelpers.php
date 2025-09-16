<?php

namespace App\Traits;

use App\Enums\TrangThaiDonHang;

trait HasTrangThaiDonHangHelpers
{
    public function isPending()
    {
        return $this->is(TrangThaiDonHang::pending);
    }

    public function isConfirmed()
    {
        return $this->is(TrangThaiDonHang::confirmed);
    }

    public function isShipping()
    {
        return $this->is(TrangThaiDonHang::shipping);
    }

    public function isCompleted()
    {
        return $this->is(TrangThaiDonHang::completed);
    }

    public function isCancelled()
    {
        return $this->is(TrangThaiDonHang::cancelled);
    }

    public function isFailed()
    {
        return $this->is(TrangThaiDonHang::delivery_failed);
    }

    public function isReturned()
    {
        return $this->is(TrangThaiDonHang::delivery_returned);
    }
    public function canNhanVeKho()
    {
        return $this->trang_thai === TrangThaiDonHang::delivery_returned->value;
    }

    public function canGiaoLai()
    {
        return $this->trang_thai === TrangThaiDonHang::delivery_failed->value && $this->so_lan_giao_that_bai < 2;
    }
}
