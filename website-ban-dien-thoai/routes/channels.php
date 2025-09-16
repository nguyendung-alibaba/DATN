<?php 
use Illuminate\Support\Facades\Broadcast;
use App\Models\DonHang;

Broadcast::channel('donhang.{donHangId}', function ($user, $donHangId) {
    logger('User: ', [$user]);
    return \App\Models\DonHang::where('id', $donHangId)->where('user_id', $user->id)->exists();
});

