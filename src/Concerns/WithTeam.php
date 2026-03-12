<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait WithTeam
{
    public function team(): BelongsTo
    {
        return $this->belongsTo(config('stollstack-teams.models.team'));
    }

    public function scopeForTeam(Builder $query, $team): Builder
    {
        return $query->where('team_id', $team instanceof Model ? $team->id : $team);
    }

    public function scopeForCurrentTeam(Builder $query): Builder
    {
        $user = auth()->user();

        return $query->where('team_id', $user?->currentTeam?->id);
    }

    public function belongsToTeam($team): bool
    {
        return (int) $this->team_id === (int) ($team instanceof Model ? $team->id : $team);
    }

    public function belongsToCurrentTeam(): bool
    {
        $user = auth()->user();

        return $user?->currentTeam && $this->belongsToTeam($user->currentTeam);
    }

    public function assignToTeam($team): void
    {
        $this->forceFill(['team_id' => $team instanceof Model ? $team->id : $team])->save();
    }
}
