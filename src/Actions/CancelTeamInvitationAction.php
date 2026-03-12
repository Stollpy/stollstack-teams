<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Actions;

use Illuminate\Validation\ValidationException;
use StollStack\Feature\Teams\Models\TeamInvitation;

class CancelTeamInvitationAction
{
    public function execute($user, TeamInvitation $invitation): void
    {
        $team = $user->currentTeam;

        if (! $user->canManageTeam($team)) {
            throw ValidationException::withMessages([
                'invitation' => ['You are not authorized to cancel invitations.'],
            ]);
        }

        if (! $invitation->belongsToTeam($team)) {
            throw ValidationException::withMessages([
                'invitation' => ['This invitation does not belong to your current team.'],
            ]);
        }

        $invitation->delete();
    }
}
