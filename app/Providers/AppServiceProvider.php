<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
<<<<<<< HEAD
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
=======

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
>>>>>>> 32205a5 (deployment)
    public function register(): void
    {
        //
    }

<<<<<<< HEAD
    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }
=======
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
>>>>>>> 32205a5 (deployment)
    }
}
