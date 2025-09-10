<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckGuardMiddleware
{
    public function handle($request, Closure $next)
    {
        if (Auth::guard('web')->check()) {
            Auth::shouldUse('web');
        } elseif (Auth::guard('client')->check()) {
            Auth::shouldUse('client');
        } else {
            // Nếu là route admin thì về route login admin
            if ($request->is('admin/*')) {
                return redirect()->route('admin.login');
            }

            // Nếu là client thì về route login client
            return redirect()->route('login'); // hoặc route('client.login') nếu bạn đặt tên khác
        }

        return $next($request);
    }
}
