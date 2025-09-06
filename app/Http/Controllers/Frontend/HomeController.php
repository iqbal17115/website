<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\CertificateClientTypeEnum;
use App\Enums\ProductTypeEnum;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Slider;
use App\Services\CertificateClientService;
use App\Services\ProductService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Get Product, Certificate & Client Lists
     *
     * @return View|\Illuminate\Foundation\Application|Factory|Application
     */
    public function __invoke(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        // Get products of type "product"
        $products = (new ProductService())->getProductsByType([ProductTypeEnum::PRODUCT->value], 6);

        // Get certificate & client of type "certificate & client"
        $certificates = (new CertificateClientService())->getCertificateClientByType([CertificateClientTypeEnum::CERTIFICATE->value, CertificateClientTypeEnum::CLIENT->value]);


        // Retrieve all parent categories where parent_id is null
        $categories = Category::with('children', 'children.media')->whereNull('parent_id')->orderBy('display_order', 'asc')->get()->toArray();

        // Prepare the content array with the required data
        $content = [
            "product_lists" => $products['product'] ?? [],
            "certificate_lists" => $certificates['certificate_lists'] ?? [],
            "client_lists" => $certificates['client_lists'] ?? [],
            "sliders" => $sliders ?? [],
            "categories" => $categories ?? []
        ];

        // Return the view with the content array
        return view('frontend.home', compact('content'));
    }
}
