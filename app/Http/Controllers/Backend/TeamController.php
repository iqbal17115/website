<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Team\TeamRequest;
use App\Http\Requests\Team\UpdateTeamRequest;
use App\Models\Team;
use App\Services\TeamService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Lang;

class TeamController extends Controller
{
    protected TeamService $teamService;

    public function __construct(TeamService $teamService)
    {
        $this->teamService = $teamService;
    }

    /**
     * List Page
     *
     * @return View|\Illuminate\Foundation\Application|Factory|Application
     */
    public function index(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        try {
            $teams = Team::all();
            return view('backend.team.index', compact('teams'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching the teams: ' . $e->getMessage());
        }
    }

    /**
     * Create Page
     *
     * @return Application|Factory|View|\Illuminate\Foundation\Application
     */
    public function create(): \Illuminate\Foundation\Application|View|Factory|Application
    {
        return view('backend.team.create');
    }

    /**
     * Store Team
     *
     * @param TeamRequest $request
     * @return RedirectResponse
     */
    public function store(TeamRequest $request): RedirectResponse
    {
        try {
            $this->teamService->storeTeam($request->validated());
            return redirect()->route('teams.index')->with('success', Lang::get('messages.success.created'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the team: ' . $e->getMessage());
        }
    }

    /**
     * Show Page
     *
     * @param Team $team
     * @return View|\Illuminate\Foundation\Application|Factory|Application
     */
    public function show(Team $team): View|\Illuminate\Foundation\Application|Factory|Application
    {
        try {
            return view('backend.team.show', compact('team'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching the team: ' . $e->getMessage());
        }
    }

    /**
     * Edit Page
     *
     * @param Team $team
     * @return Application|Factory|View|\Illuminate\Foundation\Application
     */
    public function edit(Team $team): \Illuminate\Foundation\Application|View|Factory|Application
    {
        try {
            return view('backend.team.edit', compact('team'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while fetching the team: ' . $e->getMessage());
        }
    }

    /**
     * Update Team
     *
     * @param TeamRequest $request
     * @param Team $team
     * @return RedirectResponse
     */
    public function update(UpdateTeamRequest $request, Team $team): RedirectResponse
    {
        try {
            $this->teamService->updateTeam($team, $request->validated());
            return redirect()->route('teams.index')->with('success', Lang::get('messages.success.updated'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the team: ' . $e->getMessage());
        }
    }

    /**
     * Delete Team
     *
     * @param Team $team
     * @return RedirectResponse
     */
    public function destroy(Team $team): RedirectResponse
    {
        try {
            $this->teamService->deleteTeam($team);
            return redirect()->route('teams.index')->with('success', Lang::get('messages.success.deleted'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the team: ' . $e->getMessage());
        }
    }
}