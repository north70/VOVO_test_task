<?php

namespace App\Providers;

use App\Repository\CategoryRepository;
use App\Repository\Contract\CategoryRepositoryContract;
use App\Repository\Contract\ProductRepositoryContract;
use App\Repository\ProductRepository;
use App\Service\CategoryService;
use App\Service\Contract\CategoryServiceContract;
use App\Service\Contract\ProductServiceContract;
use App\Service\ProductService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind repository contracts to implementations
        $this->app->bind(
            CategoryRepositoryContract::class,
            CategoryRepository::class
        );

        $this->app->bind(
            ProductRepositoryContract::class,
            ProductRepository::class
        );

        // Bind service contracts to implementations
        $this->app->bind(
            CategoryServiceContract::class,
            CategoryService::class
        );

        $this->app->bind(
            ProductServiceContract::class,
            ProductService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
