<?php

namespace App\Providers;

use App\Models\Offer;
use App\Models\Setting;
use App\Models\BlogPost;
use App\Models\Review;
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
        View::composer(['components.public.header', 'public.contact','components.public.socialmedia-blogs',], function ($view): void {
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

        View::composer('components.public.tour', function ($view): void {
            $reviews = Review::query()
            ->where('status', 'accepted')
            ->latest()
            ->paginate(5);

            $view->with('reviews', $reviews);
        });

        View::composer('components.public.blog', function ($view): void {
            $previousIds = session('home.blog_ids', []);

            $published = BlogPost::query()
                ->where('status', 'published')
                ->where('published_at', '<=', now());

            $posts = (clone $published)
                ->whereNotIn('id', $previousIds)
                ->inRandomOrder()
                ->limit(2)
                ->get();

            $missing = 2 - $posts->count();

            if ($missing > 0 && $previousIds !== []) {
                $posts = $posts->concat(
                    (clone $published)
                        ->whereIn('id', $previousIds)
                        ->inRandomOrder()
                        ->limit($missing)
                        ->get()
                );
            }

            session(['home.blog_ids' => $posts->pluck('id')->all()]);

            $view->with('homeBlogPosts', $posts);
        });
    }
}
