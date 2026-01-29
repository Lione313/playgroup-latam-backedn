<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Interfaces\IImageUploadService;
use App\Services\ImageUploadService;
use App\Services\Interfaces\IProductService;
use App\Services\ProductService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(IImageUploadService::class, ImageUploadService::class);
        $this->app->bind(IProductService::class, ProductService::class);

        
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
