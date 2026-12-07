<?php

namespace App\Providers;

use App\Models\Offer;
use App\Models\Setting;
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
        View::composer(['components.public.header', 'public.contact',], function ($view): void {
            $view->with('siteSettings', Setting::query()->first());
        });

        View::composer('components.public.footer', function ($view): void {
            $view->with('siteSettings', Setting::query()->first());
        });

        View::composer('components.public.offers-home', function ($view): void {
            $view->with('offers', Offer::query()
            ->visible()
            ->whereNotNull('image_path')
            ->latest('id')
            ->limit(8)
            ->get());
        });
    }
}
