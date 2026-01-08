<?php

namespace App\Providers;

use App\Services\PaymentProvider;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if ($this->app->isLocal()) {
            $this->app->register(\Knuckles\Scribe\ScribeServiceProvider::class);
        }
        $this->app->singleton(PaymentProvider::class, function ($app) {
            return new PaymentProvider();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
