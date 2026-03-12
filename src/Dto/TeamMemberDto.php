<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Dto;

use StollStack\Feature\Dto\AbstractDto;

class TeamMemberDto extends AbstractDto
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public ?string $profile_photo_url,
        public string $role,
        public bool $is_owner,
        public ?string $joined_at,
    ) {}

    public static function fromModel(object $user, object $team): self
    {
        $isOwner = $team->isOwnedBy($user);

        return new self(
            id: $user->id,
            name: $user->name,
            email: $user->email,
            profile_photo_url: $user->profile_photo_url ?? null,
            role: $isOwner
                ? config('stollstack-teams.owner_role')
                : ($user->pivot?->role ?? config('stollstack-teams.default_role')),
            is_owner: $isOwner,
            joined_at: $user->pivot?->created_at?->toISOString(),
        );
    }
}
