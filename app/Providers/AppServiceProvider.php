<?php

namespace App\Providers;

use App\Helpers\DateHelper;
use App\Services\LayoutService;
use Illuminate\Support\Facades\URL;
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
        if (
            !app()->runningInConsole() &&
            (str_starts_with((string) config('app.url'), 'https://') || request()->header('X-Forwarded-Proto') === 'https')
        ) {
            URL::forceScheme('https');
        }

        View::share('bulanIndo', DateHelper::BULAN_INDO);

        View::composer(['layouts.websites', 'websites.*'], function ($view) {
            $layoutService = app(LayoutService::class);
            $view->with($layoutService->getLayoutData());
        });
    }
}
