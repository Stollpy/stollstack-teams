<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Actions;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UpdateTeamMemberRoleAction
{
    public function execute($user, $team, $member, string $role): void
    {
        Validator::make(['role' => $role], [
            'role' => ['required', 'string', Rule::in(config('stollstack-teams.roles'))],
        ])->validate();

        if ($team->isOwnedBy($member)) {
            throw ValidationException::withMessages([
                'role' => ['The team owner\'s role cannot be changed.'],
            ]);
        }

        if ($role === config('stollstack-teams.owner_role') && ! $team->isOwnedBy($user)) {
            throw ValidationException::withMessages([
                'role' => ['Only the team owner can promote members to administrator.'],
            ]);
        }

        $team->updateUserRole($member, $role);
    }
}
