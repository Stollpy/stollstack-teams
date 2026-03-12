<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Actions;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class UpdateTeamAction
{
    public function execute($user, $team, array $data): void
    {
        if (! $user->canManageTeam($team)) {
            throw ValidationException::withMessages([
                'team' => ['You are not authorized to update this team.'],
            ]);
        }

        Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'cover_image' => ['nullable', 'image', 'max:2048'],
        ])->validate();

        $team->forceFill(['name' => $data['name']]);

        if (isset($data['cover_image']) && $data['cover_image']) {
            $path = $data['cover_image']->store('team-covers', 'public');
            $team->forceFill(['cover_image_path' => $path]);
        }

        $team->save();
    }
}
