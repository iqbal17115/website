<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Services\TeamService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class TeamController extends Controller
{
    /**
     * Get Team Lists
     *
     * @return View|\Illuminate\Foundation\Application|Factory|Application
     */
    public function __invoke(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        //Set Breadcrumbs
        $breadcrumbs = [
            ['url' => route('home'), 'title' => 'Home'],
            ['url' => null, 'title' => 'Teams'],
        ];

        // Get All Team Members
        $teams = Team::all();

        // Prepare the content array with the required data
        $content = [
            "team_lists" => $teams,
            "breadcrumbs" => $breadcrumbs ?? []
        ];

        return view('frontend.team', compact('content'));
    }
}
