<?php

namespace App\Providers;

use App\Models\Order;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');
        Paginator::defaultView('vendor.pagination.bakein');
        Paginator::defaultSimpleView('vendor.pagination.bakein');

        // Jumlah pesanan yang menunggu verifikasi untuk badge di sidebar.
        View::composer('layouts.dashboard', function ($view) {
            $view->with('pendingCount', Order::where('status', 'menunggu_verifikasi')->count());
        });
    }
}
