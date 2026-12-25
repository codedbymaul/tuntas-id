<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        if (app()->runningInConsole()) {
            return;
        }

        $forwardedHost = (string) request()->header('x-forwarded-host');
        $host = request()->getHost();

        $rawHost = str_contains($forwardedHost, 'devtunnels.ms')
            ? $forwardedHost
            : (str_contains($host, 'devtunnels.ms') ? $host : '');

        if ($rawHost !== '') {
            $tunnelHost = trim(explode(',', $rawHost)[0]);
            URL::forceScheme('https');
            URL::forceRootUrl('https://' . $tunnelHost);
        }
    }
}
