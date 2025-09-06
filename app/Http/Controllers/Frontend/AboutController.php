<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\ProductTypeEnum;
use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Services\ProductService;
use App\Services\TeamService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class AboutController extends Controller
{
    /**
     * Get Accessory, Goods & Team For About Page
     *
     * @return View|\Illuminate\Foundation\Application|Factory|Application
     */
    public function __invoke(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        $breadcrumbs = [
            ['url' => route('home'), 'title' => 'Home'],
            ['url' => null, 'title' => 'About'],
        ];

        // Get products of type "accessory" and "goods"
        $products = (new ProductService())->getProductsByType([ProductTypeEnum::ACCESSORY->value, ProductTypeEnum::GOODS->value]);

        // Get Limited Team Members
        $teams = Team::limit(4)->get();

        // Prepare the content array with the required data
        $content = [
            "accessory_lists" => $products['accessory'] ?? [],
            "good_lists" => $products['goods'] ?? [],
            "team_lists" => $teams ?? [],
            "breadcrumbs" => $breadcrumbs ?? []
        ];

        // Return the view with the content array
        return view('frontend.about', compact('content'));
    }
}
