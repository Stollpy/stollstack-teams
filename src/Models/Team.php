<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    protected $fillable = [
        'name',
        'user_id',
        'personal_team',
        'cover_image_path',
    ];

    protected function casts(): array
    {
        return [
            'personal_team' => 'boolean',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model'), 'user_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            config('auth.providers.users.model'),
            'team_user'
        )->withPivot('role')->withTimestamps();
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(config('stollstack-teams.models.invitation'));
    }

    public function hasUser($user): bool
    {
        return $this->users->contains(fn ($u) => $u->id === $user->id)
            || (int) $this->user_id === (int) $user->id;
    }

    public function isOwnedBy($user): bool
    {
        return (int) $this->user_id === (int) $user->id;
    }

    public function addUser($user, ?string $role = null): void
    {
        $this->users()->attach($user->id, [
            'role' => $role ?? config('stollstack-teams.default_role'),
        ]);
    }

    public function removeUser($user): void
    {
        $this->users()->detach($user->id);
    }

    public function updateUserRole($user, string $role): void
    {
        $this->users()->updateExistingPivot($user->id, ['role' => $role]);
    }

    protected function membersCount(): Attribute
    {
        return Attribute::get(fn () => $this->users()->count() + 1);
    }

    protected function initials(): Attribute
    {
        return Attribute::get(function () {
            $words = explode(' ', trim($this->name));

            return count($words) >= 2
                ? mb_strtoupper(mb_substr($words[0], 0, 1).mb_substr($words[1], 0, 1))
                : mb_strtoupper(mb_substr($this->name, 0, 2));
        });
    }

    public function hasPendingInvitationFor(string $email): bool
    {
        return $this->invitations()->where('email', $email)->exists();
    }

    public function toDto(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'user_id' => $this->user_id,
            'personal_team' => $this->personal_team,
            'cover_image_path' => $this->cover_image_path,
        ];
    }
}
