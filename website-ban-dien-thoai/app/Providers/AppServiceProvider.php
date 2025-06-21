<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        view()->composer('client.layouts.app', function ($view) {
        $cartCount = 0;
        if (auth()->check()) {
            $cart = \App\Models\GioHang::where('user_id', auth()->id())->first();
            if ($cart) {
                $cartCount = $cart->chiTietGioHang()->sum('so_luong');
            }
        } else {
            // Nếu dùng session cho khách
            $cartId = session('cart_id');
            if ($cartId) {
                $cart = \App\Models\GioHang::find($cartId);
                if ($cart) {
                    $cartCount = $cart->chiTietGioHang()->sum('so_luong');
                }
            }
        }
        $view->with('cartCount', $cartCount);
    });
    }
}
