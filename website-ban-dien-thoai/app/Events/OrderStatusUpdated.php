<?php

// app/Events/OrderStatusUpdated.php
// app/Events/OrderStatusUpdated.php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $donHang;
    public $trangThai;

    public function __construct($donHang, $trangThai)
    {
        $this->donHang = $donHang;
        $this->trangThai = $trangThai;
    }

    public function broadcastOn()
    {
        return new Channel('donhang.' . $this->donHang->id);
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->donHang->id,
            'ma_don_hang' => $this->donHang->ma_don_hang,
            'trang_thai' => $this->trangThai,
            'updated_at' => $this->donHang->updated_at->toDateTimeString()
        ];
    }
}
