<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Dto;

use StollStack\Feature\Dto\AbstractDto;
use StollStack\Feature\Teams\Models\Team;

class TeamDto extends AbstractDto
{
    public function __construct(
        public int $id,
        public string $name,
        public int $user_id,
        public ?string $cover_image_url,
        public ?string $user_role,
        public bool $is_owner,
        public bool $can_manage,
        public bool $can_delete,
        public ?string $initials,
        public int $members_count,
        public string $created_at,
    ) {}

    public static function fromModel(Team $team, ?object $user = null): self
    {
        $isOwner = $user ? $team->isOwnedBy($user) : false;

        return new self(
            id: $team->id,
            name: $team->name,
            user_id: $team->user_id,
            cover_image_url: $team->cover_image_path
                ? asset('storage/'.$team->cover_image_path)
                : null,
            user_role: $user ? ($isOwner ? config('stollstack-teams.owner_role') : $user->roleInTeam($team)) : null,
            is_owner: $isOwner,
            can_manage: $user ? $user->canManageTeam($team) : false,
            can_delete: $isOwner && ($user?->allTeams()->count() > 1),
            initials: $team->initials,
            members_count: $team->members_count,
            created_at: $team->created_at->toISOString(),
        );
    }
}
