<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Dto;

use StollStack\Feature\Dto\AbstractDto;
use StollStack\Feature\Teams\Models\TeamInvitation;

class TeamInvitationDto extends AbstractDto
{
    public function __construct(
        public int $id,
        public string $email,
        public string $role,
        public int $team_id,
        public string $created_at,
    ) {}

    public static function fromModel(TeamInvitation $invitation): self
    {
        return new self(
            id: $invitation->id,
            email: $invitation->email,
            role: $invitation->role,
            team_id: $invitation->team_id,
            created_at: $invitation->created_at->toISOString(),
        );
    }
}
