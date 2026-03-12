<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Actions;

use Illuminate\Validation\ValidationException;
use StollStack\Feature\Teams\Models\TeamInvitation;

class AcceptTeamInvitationAction
{
    public function execute($user, TeamInvitation $invitation): void
    {
        if ($user->email !== $invitation->email) {
            throw ValidationException::withMessages([
                'invitation' => ['This invitation is not for your account.'],
            ]);
        }

        $team = $invitation->team;

        if ($team->hasUser($user)) {
            $invitation->delete();

            throw ValidationException::withMessages([
                'invitation' => ['You are already a member of this team.'],
            ]);
        }

        $team->addUser($user, $invitation->role);
        $invitation->delete();

        if (! $user->currentTeam) {
            $user->switchTeam($team);
        }
    }
}
