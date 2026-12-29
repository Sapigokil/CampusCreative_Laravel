<?php

namespace App\Providers;

use App\Models\FooterSetting;
use App\Models\Permission;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.front', function ($view) {
            $view->with([
                'footer'         => FooterSetting::first(),
                'footerServices' => Service::where('is_active', 1)
                    ->orderBy('order_position', 'asc')
                    ->get(),
            ]);
        });

        // Admin otomatis lolos semua Gate / @can (open all)
        Gate::before(function (User $user, string $ability) {
            return $user->isAdmin() ? true : null;
        });

        if (Schema::hasTable('permissions')) {
            foreach (Permission::pluck('slug') as $slug) {
                Gate::define($slug, fn (User $user) => $user->hasPermission($slug));
            }
        }
    }
}