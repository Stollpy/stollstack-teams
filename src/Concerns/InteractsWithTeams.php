<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Concerns;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

trait InteractsWithTeams
{
    public function ownedTeams(): HasMany
    {
        return $this->hasMany(config('stollstack-teams.models.team'), 'user_id');
    }

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(
            config('stollstack-teams.models.team'),
            'team_user'
        )->withPivot('role')->withTimestamps();
    }

    public function currentTeam(): BelongsTo
    {
        return $this->belongsTo(config('stollstack-teams.models.team'), 'current_team_id');
    }

    public function switchTeam($team): void
    {
        $this->forceFill(['current_team_id' => $team->id])->save();
        $this->setRelation('currentTeam', $team);
    }

    public function belongsToTeam($team): bool
    {
        return $this->teams->contains(fn ($t) => $t->id === $team->id)
            || $this->ownedTeams->contains(fn ($t) => $t->id === $team->id);
    }

    public function roleInTeam($team): ?string
    {
        $membership = $this->teams->firstWhere('id', $team->id);

        return $membership?->pivot?->role;
    }

    public function isTeamOwner($team): bool
    {
        return (int) $team->user_id === (int) $this->id;
    }

    public function allTeams(): Collection
    {
        return $this->ownedTeams->merge($this->teams)->unique('id');
    }

    public function hasTeam(): bool
    {
        return $this->allTeams()->isNotEmpty();
    }

    public function currentTeamRole(): ?string
    {
        $team = $this->currentTeam;

        return $team ? $this->roleInTeam($team) : null;
    }

    public function canManageTeam($team): bool
    {
        return $this->isTeamOwner($team)
            || $this->roleInTeam($team) === config('stollstack-teams.owner_role');
    }

    public function canManageCurrentTeam(): bool
    {
        return $this->currentTeam && $this->canManageTeam($this->currentTeam);
    }

    public function isCurrentTeamOwner(): bool
    {
        return $this->currentTeam && $this->isTeamOwner($this->currentTeam);
    }
}
