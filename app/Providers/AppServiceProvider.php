<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\FooterSetting;
use App\Models\Service;
use Illuminate\Support\Facades\View;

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
    View::composer('layouts.front', function ($view) {
        $view->with([
            'footer'         => FooterSetting::first(),
            'footerServices' => Service::where('is_active', 1)
                ->orderBy('order_position', 'asc')
                ->get(),
        ]);
    });
}
}
