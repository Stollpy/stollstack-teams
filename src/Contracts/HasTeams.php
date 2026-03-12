<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Contracts;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

interface HasTeams
{
    public function ownedTeams(): HasMany;

    public function teams(): BelongsToMany;

    public function currentTeam(): BelongsTo;

    public function switchTeam($team): void;

    public function belongsToTeam($team): bool;

    public function roleInTeam($team): ?string;

    public function isTeamOwner($team): bool;

    public function allTeams(): Collection;

    public function hasTeam(): bool;
}
