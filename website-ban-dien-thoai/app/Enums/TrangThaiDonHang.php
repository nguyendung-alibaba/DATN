<?php

namespace App\Enums;

enum TrangThaiDonHang: string
{
    case pending = 'pending';         // ✅ khớp DB
    case confirmed = 'confirmed';     // ✅ khớp DB
    case shipping = 'shipping';
    case completed = 'completed';
    case cancelled = 'cancelled';
    case delivery_failed = 'failed';
    case delivery_returned = 'returned';
    case waiting_return = 'complaint';
    case refund_completed = 'refunded';
}
