<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Actions;

use Illuminate\Validation\ValidationException;

class LeaveTeamAction
{
    public function execute($user, $team): void
    {
        if ($team->isOwnedBy($user)) {
            throw ValidationException::withMessages([
                'team' => ['The team owner cannot leave the team.'],
            ]);
        }

        if ($user->allTeams()->count() <= 1) {
            throw ValidationException::withMessages([
                'team' => ['You must belong to at least one team.'],
            ]);
        }

        $team->removeUser($user);

        if ((int) $user->current_team_id === (int) $team->id) {
            $user->switchTeam($user->allTeams()->first());
        }
    }
}
