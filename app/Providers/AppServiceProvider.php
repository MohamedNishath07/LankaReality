<?php

namespace App\Providers;

use App\Models\WebsiteSetting;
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
        View::composer('*', function ($view) {
            // Included views inherit the parent settings.
            if (isset($view->getData()['siteSettings'])) {
                return;
            }
            try {
                $view->with('siteSettings', WebsiteSetting::allSettings());
            } catch (\Exception $e) {
                $view->with('siteSettings', \App\Support\SiteContent::defaults());
            }
        });
    }
}
