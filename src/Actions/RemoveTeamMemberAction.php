<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Actions;

use Illuminate\Validation\ValidationException;

class RemoveTeamMemberAction
{
    public function execute($user, $team, $member): void
    {
        if ($team->isOwnedBy($member)) {
            throw ValidationException::withMessages([
                'member' => ['The team owner cannot be removed.'],
            ]);
        }

        $memberRole = $team->users->firstWhere('id', $member->id)?->pivot?->role;

        if ($memberRole === config('stollstack-teams.owner_role') && ! $team->isOwnedBy($user)) {
            throw ValidationException::withMessages([
                'member' => ['Only the team owner can remove administrators.'],
            ]);
        }

        $team->removeUser($member);

        if ((int) $member->current_team_id === (int) $team->id) {
            $remaining = $member->fresh()->allTeams();

            if ($remaining->isNotEmpty()) {
                $member->switchTeam($remaining->first());
            }
        }
    }
}
