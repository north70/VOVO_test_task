<?php

namespace App\Providers;

use App\Repository\CategoryRepository;
use App\Repository\Contract\CategoryRepositoryContract;
use App\Service\CategoryService;
use App\Service\Contract\CategoryServiceContract;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind repository contract to implementation
        $this->app->bind(
            CategoryRepositoryContract::class,
            CategoryRepository::class
        );

        // Bind service contract to implementation
        $this->app->bind(
            CategoryServiceContract::class,
            CategoryService::class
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
