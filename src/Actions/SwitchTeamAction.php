<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Actions;

use Illuminate\Session\Store;
use Illuminate\Validation\ValidationException;

class SwitchTeamAction
{
    public function execute($user, $team, Store $session): void
    {
        if (! $user->belongsToTeam($team)) {
            throw ValidationException::withMessages([
                'team' => ['You are not a member of this team.'],
            ]);
        }

        $user->switchTeam($team);

        $session->forget([
            'current_project_id',
        ]);
    }
}
