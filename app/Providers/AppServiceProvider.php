<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\CartItem;
use App\Models\Notification;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Bagikan jumlah item keranjang & notifikasi belum dibaca ke semua view.
        // once() memastikan query hanya berjalan sekali per request, meski composer
        // dipanggil berkali-kali karena sub-view atau component.
        View::composer('*', function ($view) {
            $cartCount = once(function () {
                return Auth::check()
                    ? (int) CartItem::where('user_id', Auth::id())->sum('quantity')
                    : 0;
            });

            $notifCount = once(function () {
                return Auth::check()
                    ? (int) Notification::where('user_id', Auth::id())->where('is_read', false)->count()
                    : 0;
            });

            $view->with('globalCartCount', $cartCount)
                 ->with('globalNotifCount', $notifCount);
        });
    }
}
