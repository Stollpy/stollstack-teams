<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Inertia\Inertia;
use StollStack\Feature\Teams\Actions\CancelTeamInvitationAction;
use StollStack\Feature\Teams\Actions\InviteTeamMemberAction;
use StollStack\Feature\Teams\Actions\RemoveTeamMemberAction;
use StollStack\Feature\Teams\Actions\UpdateTeamMemberRoleAction;
use StollStack\Feature\Teams\Dto\TeamDto;
use StollStack\Feature\Teams\Dto\TeamInvitationDto;
use StollStack\Feature\Teams\Dto\TeamMemberDto;
use StollStack\Feature\Teams\Models\TeamInvitation;

class TeamMemberController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $team = $user->currentTeam;

        $members = $team->users->map(
            fn ($member) => TeamMemberDto::fromModel($member, $team)
        );

        $owner = TeamMemberDto::fromModel($team->owner, $team);

        $invitations = $team->invitations->map(
            fn ($invitation) => TeamInvitationDto::fromModel($invitation)
        );

        return Inertia::render('Members/Index', [
            'team' => TeamDto::fromModel($team, $user),
            'members' => $members->prepend($owner)->unique('id'),
            'invitations' => $invitations,
            'roles' => config('stollstack-teams.roles'),
        ]);
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $team = $user->currentTeam;

        return Inertia::render('Members/Create', [
            'team' => TeamDto::fromModel($team, $user),
            'roles' => config('stollstack-teams.roles'),
        ]);
    }

    public function store(Request $request, InviteTeamMemberAction $action)
    {
        $user = $request->user();
        $team = $user->currentTeam;

        $action->execute($user, $team, $request->all());

        return back()->with('success', 'Invitation sent.');
    }

    public function edit(Request $request, $user)
    {
        $currentUser = $request->user();
        $team = $currentUser->currentTeam;

        $member = $team->users->firstWhere('id', $user->id) ?? $user;

        return Inertia::render('Members/Edit', [
            'team' => TeamDto::fromModel($team, $currentUser),
            'member' => TeamMemberDto::fromModel($member, $team),
            'roles' => config('stollstack-teams.roles'),
        ]);
    }

    public function update(Request $request, $user, UpdateTeamMemberRoleAction $action)
    {
        $currentUser = $request->user();
        $team = $currentUser->currentTeam;

        $action->execute($currentUser, $team, $user, $request->input('role'));

        return back()->with('success', 'Member role updated.');
    }

    public function destroy(Request $request, $user, RemoveTeamMemberAction $action)
    {
        $currentUser = $request->user();
        $team = $currentUser->currentTeam;

        $action->execute($currentUser, $team, $user);

        return back()->with('success', 'Member removed.');
    }

    public function cancelInvitation(Request $request, TeamInvitation $invitation, CancelTeamInvitationAction $action)
    {
        $action->execute($request->user(), $invitation);

        return back()->with('success', 'Invitation cancelled.');
    }

    public function resendTeamInvitation(Request $request, TeamInvitation $invitation)
    {
        $user = $request->user();
        $team = $user->currentTeam;

        if (! $user->canManageTeam($team)) {
            abort(403, 'You are not authorized to resend invitations.');
        }

        if (! $invitation->belongsToTeam($team)) {
            abort(403, 'This invitation does not belong to your current team.');
        }

        return back()->with('success', 'Invitation resent.');
    }
}
