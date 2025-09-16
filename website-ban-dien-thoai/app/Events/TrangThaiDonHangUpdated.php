<?php

namespace App\Events;

use App\Models\DonHang;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

class TrangThaiDonHangUpdated implements ShouldBroadcastNow
{
    use SerializesModels;

    public $donHangId;
    public $trangThai;
    public $trangThaiText;
    public $trangThaiMau;

    public function __construct($donHangId, $trangThai)
    {
        $this->donHangId = $donHangId;
        $this->trangThai = $trangThai;

        // Lấy thông tin hiển thị từ model
        $this->trangThaiText = DonHang::getTrangThaiText($trangThai);
        $this->trangThaiMau  = DonHang::getTrangThaiMau($trangThai);
    }

    public function broadcastOn()
    {
        return new PrivateChannel('donhang.' . $this->donHangId);
    }

    public function broadcastWith()
    {
        return [
            'trangThai' => $this->trangThai,
            'trangThaiText' => $this->trangThaiText,
            'trangThaiMau' => $this->trangThaiMau,
        ];
    }

    public function broadcastAs()
    {
        return 'TrangThaiDonHangUpdated';
    }
}
