<?php

namespace App\Providers;

use App\Enums\ProductTypeEnum;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        view()->composer('*', function ($view) {
            $products = (new ProductService())->getProductsByType([ProductTypeEnum::PRODUCT->value]);
            $view->with('products', $products['product'] ?? []);
        });
    }
}
