<?php

namespace App\Providers;

use App\Services\CartService;
use App\Services\CatalogService;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Reference data is memoised for the length of one request.
        $this->app->scoped(CatalogService::class);
    }

    public function boot(): void
    {
        Blade::component('icon', \App\View\Components\Icon::class);

        View::composer('layouts.app', function ($view) {
            $locale = app()->getLocale();

            try {
                $count = app(CartService::class)->count();
            } catch (Throwable) {
                $count = 0; // error pages must still render
            }

            $view->with([
                'locale' => $locale,
                'dir' => config("t2.locales.$locale.dir", 'rtl'),
                'otherLocale' => $locale === 'ar' ? 'en' : 'ar',
                'bagCount' => $count,
                'instagram' => config('t2.instagram'),
            ]);
        });
    }
}
