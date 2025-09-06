<?php

namespace App\Providers;

use App\Enums\ProductTypeEnum;
use App\Services\CategoryService;
use App\Services\ProductService;
use App\Services\SettingService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            // Get products of type "product" & make it global
            $view->with('products', (new ProductService())->getProductsByType([ProductTypeEnum::PRODUCT->value]));
            //
            $view->with('parent_categories', (new CategoryService())->getCategories());

            // Get the first setting
            $setting = (new SettingService())->getSetting();

            // Prepare the setting content array & make it global
            $view->with('setting_content', [
                "company_name" => optional($setting)->company_name,
                "company_title_1" => optional($setting)->company_title_1,
                "company_title_2" => optional($setting)->company_title_2,
                "company_title_3" => optional($setting)->company_title_3,
                "about_us_details" => optional($setting)->about_us_details,
                "phone" => optional($setting)->phone,
                "email" => optional($setting)->email,
                "facebook" => optional($setting)->facebook,
                "twitter" => optional($setting)->twitter,
                "instagram" => optional($setting)->instagram,
                "linkedin" => optional($setting)->linkedin,
                "address_1" => optional($setting)->address_1,
                "address_2" => optional($setting)->address_2,
                "address_3" => optional($setting)->address_3,
                "google_map_address" => optional($setting)->google_map_address,
                "image" => optional($setting)->image,
                "focus_image" => optional($setting)->focus_image,
                "logo" => optional($setting)->logo
            ]);
        });
    }
}
