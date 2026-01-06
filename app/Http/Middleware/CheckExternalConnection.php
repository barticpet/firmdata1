<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\ExternalDatabaseService;

class ExternalDatabaseServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(ExternalDatabaseService::class, function ($app) {
            return new ExternalDatabaseService();
        });
    }

    public function boot()
    {
        //
    }
}
