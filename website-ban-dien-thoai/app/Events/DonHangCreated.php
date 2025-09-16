<?php

namespace App\Events;

use App\Models\DonHang;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\PrivateChannel;

class DonHangCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $donHang;

    public function __construct(DonHang $donHang)
    {
        $this->donHang = $donHang; // load quan hệ nếu cần
    }

    public function broadcastOn()
    {
        return new Channel('donhangs'); // kênh public
    }

    public function broadcastAs()
    {
        return 'DonHangCreated';
    }
}
