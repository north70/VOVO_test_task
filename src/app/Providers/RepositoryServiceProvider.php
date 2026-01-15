<?php

namespace App\Providers;

use App\Repository\CategoryRepository;
use App\Repository\Contract\CategoryRepositoryContract;
use App\Repository\Contract\ProductRepositoryContract;
use App\Repository\ProductRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            CategoryRepositoryContract::class,
            CategoryRepository::class
        );

        $this->app->bind(
            ProductRepositoryContract::class,
            ProductRepository::class
        );
    }
}
