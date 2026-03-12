<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Actions;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use StollStack\Feature\Teams\Models\TeamInvitation;

class InviteTeamMemberAction
{
    public function execute($user, $team, array $data): TeamInvitation
    {
        if (! $user->canManageTeam($team)) {
            throw ValidationException::withMessages([
                'team' => ['You are not authorized to invite members.'],
            ]);
        }

        Validator::make($data, [
            'email' => ['required', 'email', 'max:255'],
            'role' => ['required', 'string', Rule::in(config('stollstack-teams.roles'))],
        ])->validate();

        if ($team->hasPendingInvitationFor($data['email'])) {
            throw ValidationException::withMessages([
                'email' => ['An invitation has already been sent to this email address.'],
            ]);
        }

        return $team->invitations()->create([
            'email' => $data['email'],
            'role' => $data['role'],
        ]);
    }
}
