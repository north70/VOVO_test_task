<?php

namespace App\Providers;

use App\Service\CategoryService;
use App\Service\Contract\CategoryServiceContract;
use App\Service\Contract\ProductServiceContract;
use App\Service\ProductService;
use Illuminate\Support\ServiceProvider;

class ServiceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            CategoryServiceContract::class,
            CategoryService::class
        );

        $this->app->bind(
            ProductServiceContract::class,
            ProductService::class
        );
    }
}
