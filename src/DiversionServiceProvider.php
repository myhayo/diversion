<?php

namespace Myhayo\Diversion;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class DiversionServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/diversion.php' => config_path('diversion.php'),
        ], 'config');

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        Route::prefix(config('diversion.route_prefix'))
            ->namespace('Myhayo\Diversion\Http\Controllers')
            ->group(__DIR__ . '/../routes/diversion.php');
    }

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/diversion.php', 'diversion');
    }


}