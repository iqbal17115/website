<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    /**
     * Get Product Lists
     *
     * @return View|\Illuminate\Foundation\Application|Factory|Application
     */
    public function list($name): View|\Illuminate\Foundation\Application|Factory|Application
    {
        $category = Category::where('name', $name)->first();
        $categoryPath = $category->getCategoryPath();

        // Get products of category "product"
        $products = (new ProductService())->getProductsByCategory($name);

        $content = [
            "products" => $products ?? [],
            "category_path" => $categoryPath ?? [],
            "category" => $category ?? [],
        ];

        return view('frontend.products', compact('content'));
    }

    /**
     * Show Product
     *
     * @return View|\Illuminate\Foundation\Application|Factory|Application
     */
    public function show($name): View|\Illuminate\Foundation\Application|Factory|Application
    {
        $product = Product::where('name', $name)->first();
        // Get product details
        $product->load('category', 'media', 'media.mediaable');

        $content = [
            "product" => $product ?? []
        ];

        return view('frontend.product_details', compact('content'));
    }
}
