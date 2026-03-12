<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use StollStack\Feature\Teams\Actions\AcceptTeamInvitationAction;
use StollStack\Feature\Teams\Actions\CreateTeamAction;
use StollStack\Feature\Teams\Actions\DeleteTeamAction;
use StollStack\Feature\Teams\Actions\LeaveTeamAction;
use StollStack\Feature\Teams\Actions\SwitchTeamAction;
use StollStack\Feature\Teams\Actions\UpdateTeamAction;
use StollStack\Feature\Teams\Dto\TeamDto;
use StollStack\Feature\Teams\Models\Team;
use StollStack\Feature\Teams\Models\TeamInvitation;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $teams = $user->allTeams()->map(
            fn ($team) => TeamDto::fromModel($team, $user)
        );

        return Inertia::render('Teams/Index', [
            'teams' => $teams,
        ]);
    }

    public function create()
    {
        return Inertia::render('Teams/Create');
    }

    public function store(Request $request, CreateTeamAction $action)
    {
        $team = $action->execute($request->user(), $request->all());

        return redirect()->route('teams.show', $team)
            ->with('success', 'Team created successfully.');
    }

    public function show(Request $request, Team $team)
    {
        $user = $request->user();

        return Inertia::render('Teams/Show', [
            'team' => TeamDto::fromModel($team, $user),
        ]);
    }

    public function update(Request $request, Team $team, UpdateTeamAction $action)
    {
        $action->execute($request->user(), $team, $request->all());

        return back()->with('success', 'Team updated successfully.');
    }

    public function destroy(Request $request, Team $team, DeleteTeamAction $action)
    {
        $action->execute($request->user(), $team);

        return redirect()->route('teams.index')
            ->with('success', 'Team deleted successfully.');
    }

    public function switch(Request $request, Team $team, SwitchTeamAction $action)
    {
        $action->execute($request->user(), $team, $request->session());

        return redirect()->route('teams.index')
            ->with('success', 'Switched to team "'.$team->name.'".');
    }

    public function leave(Request $request, Team $team, LeaveTeamAction $action)
    {
        $action->execute($request->user(), $team);

        return redirect()->route('teams.index')
            ->with('success', 'You have left the team.');
    }

    public function acceptInvitation(Request $request, TeamInvitation $invitation, AcceptTeamInvitationAction $action)
    {
        $action->execute($request->user(), $invitation);

        return redirect()->route('teams.index')
            ->with('success', 'Invitation accepted.');
    }
}
