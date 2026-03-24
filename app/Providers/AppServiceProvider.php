<?php

namespace App\Providers;

use App\Support\SettingsStore;
use Illuminate\Support\ServiceProvider;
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
        $settings = SettingsStore::all();

        if (!empty($settings['timezone'])) {
            config(['app.timezone' => $settings['timezone']]);
            @date_default_timezone_set($settings['timezone']);
        }

        if (!empty($settings['locale'])) {
            config(['app.locale' => $settings['locale']]);
            app()->setLocale($settings['locale']);
        }

        if (!empty($settings['support_email'])) {
            config(['mail.from.address' => $settings['support_email']]);
        }

        if (!empty($settings['app_name'])) {
            config(['app.name' => $settings['app_name']]);
        }

        if (!empty($settings['primary_color'])) {
            config(['app.primary_color' => $settings['primary_color']]);
        }

        if (!empty($settings['currency_symbol'])) {
            config(['app.currency_symbol' => $settings['currency_symbol']]);
        }

        View::share('appSettings', $settings);
    }
}
