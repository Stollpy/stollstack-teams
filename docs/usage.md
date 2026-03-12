# Usage

## Creating a Team

### Via Action

```php
use StollStack\Feature\Teams\Actions\CreateTeamAction;

$action = app(CreateTeamAction::class);
$team = $action->execute($user, ['name' => 'Acme Inc.']);
```

The action validates the name, creates the team, adds the user as owner with the `owner_role`, and switches to the new team if the user doesn't have a current team.

### Via Web Routes

The package registers these routes automatically:

| Method | URI | Name |
|---|---|---|
| GET | `/teams/create` | `teams.create` |
| POST | `/teams` | `teams.store` |

## Team Member Relationships

The `InteractsWithTeams` trait provides:

```php
$user->ownedTeams;     // Teams the user owns
$user->teams;          // Teams the user is a member of (via pivot)
$user->currentTeam;    // Currently selected team
$user->allTeams();     // Owned + member teams, deduplicated
$user->hasTeam();      // Whether the user belongs to any team
```

## Switching Teams

### Via Action

```php
use StollStack\Feature\Teams\Actions\SwitchTeamAction;

$action = app(SwitchTeamAction::class);
$action->execute($user, $team, session());
```

### Via Web Route

| Method | URI | Name |
|---|---|---|
| POST | `/teams/{team}/switch` | `teams.switch` |

The session is cleaned up on switch (e.g. `current_project_id` is forgotten).

## Checking Roles & Ownership

```php
$user->roleInTeam($team);         // 'administrator', 'developer', 'member', or null
$user->isTeamOwner($team);        // true if user created the team
$user->belongsToTeam($team);      // true if user is owner or member
$user->canManageTeam($team);      // owner or owner_role
$user->canManageCurrentTeam();    // shortcut for current team
$user->isCurrentTeamOwner();      // shortcut for current team
$user->currentTeamRole();         // role in current team
```

## Inviting Members

### Via Action

```php
use StollStack\Feature\Teams\Actions\InviteTeamMemberAction;

$action = app(InviteTeamMemberAction::class);
$invitation = $action->execute($user, $team, [
    'email' => 'dev@example.com',
    'role' => 'developer',
]);
```

Validates that:
- The user can manage the team
- The role is valid (from config)
- No pending invitation exists for that email

### Via Web Routes

| Method | URI | Name |
|---|---|---|
| GET | `/members/create` | `members.create` |
| POST | `/members` | `members.store` |

## Accepting Invitations

Invitations are accepted via a signed URL:

| Method | URI | Name |
|---|---|---|
| GET | `/teams/invitations/{invitation}/accept` | `teams.invitations.accept` |

The URL is signed — no authentication required to access it, but it can't be forged.

## Managing Members

### Web Routes

| Method | URI | Name | Middleware |
|---|---|---|---|
| GET | `/members` | `members.index` | — |
| GET | `/members/{user}/edit` | `members.edit` | `member.team` |
| PUT | `/members/{user}` | `members.update` | `member.team` |
| DELETE | `/members/{user}` | `members.destroy` | `member.team` |
| DELETE | `/members/invitations/{invitation}` | `members.invitations.cancel` | `resource.team` |
| POST | `/members/invitations/{invitation}/resend` | `members.invitations.resend` | `resource.team` |

### Available Actions

| Action | Description |
|---|---|
| `CreateTeamAction` | Create a team and assign owner. |
| `DeleteTeamAction` | Delete a team. |
| `UpdateTeamAction` | Update team name/details. |
| `SwitchTeamAction` | Switch user's current team. |
| `LeaveTeamAction` | Remove the user from a team. |
| `InviteTeamMemberAction` | Send an invitation. |
| `AcceptTeamInvitationAction` | Accept an invitation and join the team. |
| `RemoveTeamMemberAction` | Remove a member from the team. |
| `UpdateTeamMemberRoleAction` | Change a member's role. |
| `CancelTeamInvitationAction` | Cancel a pending invitation. |

All actions validate permissions and input before executing.

## Middleware

The feature registers four middleware aliases:

### `team.selected`

Ensures the user has a current team. If not, auto-selects the first available team. If the user has no teams at all, redirects to `teams.create`.

```php
Route::middleware('team.selected')->group(function () {
    // All routes here require an active team
});
```

### `team.access`

Ensures the user belongs to the team in the route parameter:

```php
Route::get('/teams/{team}', [TeamController::class, 'show'])
    ->middleware('team.access');
```

### `member.team`

Ensures the target `{user}` route parameter belongs to the current team:

```php
Route::put('/members/{user}', [MemberController::class, 'update'])
    ->middleware('member.team');
```

### `resource.team`

Ensures all route-bound models using the `WithTeam` trait belong to the current team:

```php
Route::delete('/invitations/{invitation}', [Controller::class, 'cancel'])
    ->middleware('resource.team');
```

## WithTeam Trait (for Models)

Use on any model that belongs to a team:

```php
use StollStack\Feature\Teams\Concerns\WithTeam;

class Project extends Model
{
    use WithTeam;
}
```

Provides:

```php
$project->team;                        // BelongsTo relationship
$project->belongsToTeam($team);        // Check ownership
$project->belongsToCurrentTeam();      // Check against auth user's team
$project->assignToTeam($team);         // Set team_id

// Query scopes
Project::forTeam($team)->get();
Project::forCurrentTeam()->get();
```

The `resource.team` middleware automatically checks all route-bound models with this trait.

## DTOs

### TeamDto

```php
use StollStack\Feature\Teams\Dto\TeamDto;

$dto = TeamDto::fromModel($team, $user);
// Properties: id, name, user_id, cover_image_url, user_role, is_owner,
//             can_manage, can_delete, initials, members_count, created_at
```

### TeamMemberDto

```php
use StollStack\Feature\Teams\Dto\TeamMemberDto;

$dto = TeamMemberDto::fromModel($user, $team);
// Properties: id, name, email, profile_photo_url, role, is_owner, joined_at
```

### TeamInvitationDto

```php
use StollStack\Feature\Teams\Dto\TeamInvitationDto;

$dto = TeamInvitationDto::fromModel($invitation);
// Properties: id, email, role, team_id, created_at
```

## Full Route Reference

All routes are registered automatically when the feature is activated.

| Method | URI | Name | Auth |
|---|---|---|---|
| GET | `/teams/invitations/{invitation}/accept` | `teams.invitations.accept` | Signed |
| GET | `/teams/create` | `teams.create` | `auth`, `verified` |
| POST | `/teams` | `teams.store` | `auth`, `verified` |
| GET | `/teams` | `teams.index` | Full stack |
| GET | `/teams/{team}` | `teams.show` | Full stack + `team.access` |
| PUT | `/teams/{team}` | `teams.update` | Full stack + `team.access` |
| DELETE | `/teams/{team}` | `teams.destroy` | Full stack + `team.access` |
| POST | `/teams/{team}/switch` | `teams.switch` | Full stack |
| POST | `/teams/{team}/leave` | `teams.leave` | Full stack |
| GET | `/members` | `members.index` | Full stack |
| GET | `/members/create` | `members.create` | Full stack |
| POST | `/members` | `members.store` | Full stack |
| GET | `/members/{user}/edit` | `members.edit` | Full stack + `member.team` |
| PUT | `/members/{user}` | `members.update` | Full stack + `member.team` |
| DELETE | `/members/{user}` | `members.destroy` | Full stack + `member.team` |
| DELETE | `/members/invitations/{invitation}` | `members.invitations.cancel` | Full stack + `resource.team` |
| POST | `/members/invitations/{invitation}/resend` | `members.invitations.resend` | Full stack + `resource.team` |

"Full stack" = the configurable middleware (default: `auth`, `verified`, `2fa`, `team.selected`).
