<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class ContactController extends Controller
{
    /**
     * Contact
     *
     * @return View|\Illuminate\Foundation\Application|Factory|Application
     */
    public function __invoke(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        //Set Breadcrumbs
        $breadcrumbs = [
            ['url' => route('home'), 'title' => 'Home'],
            ['url' => null, 'title' => 'Contact'],
        ];

        // Prepare the content array with the required data
        $content = [
            "breadcrumbs" => $breadcrumbs ?? []
        ];

        return view('frontend.contact', compact('content'));
    }
}
