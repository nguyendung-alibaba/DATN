<?php

namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

class BroadcastServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Broadcast::routes(['middleware' => ['auth']]); // có thể dùng 'auth:sanctum' nếu bạn dùng SPA/API

        require base_path('routes/channels.php');
    }
}
