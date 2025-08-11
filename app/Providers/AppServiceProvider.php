<?php

namespace App\Providers;

use Carbon\Carbon;
use App\Models\Pesanan;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\App;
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
        Carbon::setLocale('id');
        App::setLocale('id');
        View::composer('*', function ($view) {
            $newOrderCount = Pesanan::where('status', 'processing')->count();
            $newOrders = Pesanan::with('user')
                ->where('status', 'processing')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
    
            $view->with([
                'newOrderCount' => $newOrderCount,
                'newOrders' => $newOrders,
            ]);
        });
    }
}
