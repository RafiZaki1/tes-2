<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\ProductRepositoryInterface;
use App\Repositories\ProductRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $modules = [
            'Product',
            'Order',
        ];

        foreach ($modules as $module) {
            $this->app->bind(
                "App\Repositories\\{$module}RepositoryInterface",
                "App\Repositories\\{$module}Repository"
            );
        }
    }

    public function boot(): void {}
}