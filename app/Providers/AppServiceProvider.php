<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Every website view gets the company settings as $settings.
        View::composer(['layouts.*', 'partials.*', 'pages.*', 'errors.*'], function ($view) {
            static $settings = null;
            $settings ??= Schema::hasTable('site_settings')
                ? SiteSetting::current()
                : new SiteSetting(['company_name' => 'FAST WEBS', 'email' => 'info@fastwebs.us']);
            $view->with('settings', $settings);
        });
    }
}
