<?php

namespace App\Providers;

use App\Auth\RoleUserProvider;
use Illuminate\Support\Facades\Auth;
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
        Auth::provider('role-aware', function ($app, array $config) {
            return new RoleUserProvider($app['hash'], $config['model']);
        });

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
