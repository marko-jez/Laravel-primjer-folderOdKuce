<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\OrderNumberGenerator;

class OrderNumberServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(OrderNumberGenerator::class, function() {
            return new OrderNumberGenerator();
        }); 
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
