<?php

namespace App\Providers;

use App\Models\Service;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        // Contact form: a handful of submissions per minute, and a daily cap per visitor.
        RateLimiter::for('contact', fn (Request $request) => [
            Limit::perMinute(5)->by('contact-minute:'.$request->ip()),
            Limit::perDay(30)->by('contact-day:'.$request->ip()),
        ]);

        // Service links in the site footer.
        View::composer('components.site.footer', function ($view) {
            $view->with('footerServices', Service::query()->ordered()->get(['name', 'slug']));
        });
    }
}
