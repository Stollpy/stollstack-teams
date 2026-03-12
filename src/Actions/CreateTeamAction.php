<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Actions;

use Illuminate\Support\Facades\Validator;
use StollStack\Feature\Teams\Models\Team;

class CreateTeamAction
{
    public function execute($user, array $data): Team
    {
        Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
        ])->validate();

        $teamModel = config('stollstack-teams.models.team');

        $team = $teamModel::create([
            'name' => $data['name'],
            'user_id' => $user->id,
            'personal_team' => false,
        ]);

        $team->addUser($user, config('stollstack-teams.owner_role'));

        if (! $user->currentTeam) {
            $user->switchTeam($team);
        }

        return $team;
    }
}
