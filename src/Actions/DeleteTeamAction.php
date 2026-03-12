<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Actions;

use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class DeleteTeamAction
{
    public function execute($user, $team): void
    {
        if (! $team->isOwnedBy($user)) {
            throw ValidationException::withMessages([
                'team' => ['Only the team owner can delete this team.'],
            ]);
        }

        if ($user->allTeams()->count() <= 1) {
            throw ValidationException::withMessages([
                'team' => ['You must have at least one team.'],
            ]);
        }

        if ($team->cover_image_path) {
            Storage::disk('public')->delete($team->cover_image_path);
        }

        $team->delete();

        if ((int) $user->current_team_id === (int) $team->id) {
            $user->switchTeam($user->allTeams()->first());
        }
    }
}
