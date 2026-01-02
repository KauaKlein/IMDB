<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\core\actors\resource\interface\int_resource_actors::class,
            \App\core\infra\laravel\resources\cls_resource_actors::class
        );

        $this->app->bind(
            \App\core\movies\resource\interface\int_resource_movies::class,
            \App\core\infra\laravel\resources\cls_resource_movies::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        // DB::listen(function ($query) {
        //     \Log::info($query->sql, $query->bindings);
        // });
    }
}
