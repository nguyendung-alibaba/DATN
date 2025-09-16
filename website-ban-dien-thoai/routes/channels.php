<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\DonHang;

Broadcast::channel('donhang.{id}', function ($user, $id) {
    return (int) $user->id === (int) DonHang::find($id)->user_id;
});
Broadcast::channel('chatbox', function ($user) {
    return true; // nếu muốn ai cũng được vào
});