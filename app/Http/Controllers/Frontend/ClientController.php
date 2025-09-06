<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\CertificateClientTypeEnum;
use App\Http\Controllers\Controller;
use App\Services\CertificateClientService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class ClientController extends Controller
{
    /**
     * Get Client Lists
     *
     * @return View|\Illuminate\Foundation\Application|Factory|Application
     */
    public function __invoke(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        $breadcrumbs = [
            ['url' => route('home'), 'title' => 'Home'],
            ['url' => null, 'title' => 'Clients'],
        ];

        // Get client of type "client"
        $clients = (new CertificateClientService())->getCertificateClientByType([CertificateClientTypeEnum::CLIENT->value]);

        // Prepare the content array with the required data
        $content = [
            "client_lists" => $clients['client_lists'] ?? [],
            "breadcrumbs" => $breadcrumbs ?? []
        ];
        return view('frontend.client', compact('content'));
    }
}
