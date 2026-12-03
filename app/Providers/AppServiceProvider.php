<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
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
        View::composer('components.public.header', function ($view): void {
            $view->with('siteSettings', Setting::query()->first());
        });

        View::composer('components.public.footer', function ($view): void {
            $view->with('siteSettings', Setting::query()->first());
        });
    }
}
