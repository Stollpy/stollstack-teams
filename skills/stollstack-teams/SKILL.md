---
name: stollstack-teams
description: Explains the StollStack Teams package, Team model, InteractsWithTeams trait, team middleware, actions, DTOs, and route structure. Use when modifying team management, adding team actions, editing middleware, or working with files in stollstack/teams.
---

# StollStack Teams

## Package location
`etc/lib/stollstack/teams/` — Namespace: `StollStack\Feature\Teams\`

## Key classes

| Class | Role |
|-------|------|
| `TeamsFeature` | Feature class. Registers 4 middleware aliases, menu item, routes |
| `Contracts\HasTeams` | Interface for User model |
| `Concerns\InteractsWithTeams` | Trait: `ownedTeams()`, `teams()`, `currentTeam()`, `switchTeam()`, `belongsToTeam()`, `allTeams()`, etc. |
| `Concerns\WithTeam` | Trait for team-scoped models: `team()`, `forTeam()`, `forCurrentTeam()`, `belongsToTeam()` |
| `Models\Team` | Eloquent: `owner()`, `users()`, `invitations()`, `hasUser()`, `addUser()`, `removeUser()` |
| `Models\TeamInvitation` | Eloquent with `WithTeam`. Fillable: team_id, email, role |

## Middleware

| Alias | Class | Behavior |
|-------|-------|----------|
| `team.selected` | `EnsureTeamSelected` | Redirects to create if no teams, auto-selects first |
| `team.access` | `EnsureTeamAccess` | 403 if user doesn't belong to route's team |
| `member.team` | `EnsureMemberBelongsToTeam` | Checks `{user}` param belongs to current team |
| `resource.team` | `EnsureResourceBelongsToTeam` | Checks route models with `WithTeam` trait |

## Actions (10)

| Action | What it does |
|--------|-------------|
| `CreateTeamAction` | Creates team, adds owner as admin, sets as current |
| `DeleteTeamAction` | Owner only, must have >1 team, deletes cover |
| `UpdateTeamAction` | Admin only, validates name + cover image |
| `SwitchTeamAction` | Validates membership, calls `switchTeam()`, clears session |
| `LeaveTeamAction` | Non-owner, must have another team |
| `InviteTeamMemberAction` | Creates invitation, returns it |
| `AcceptTeamInvitationAction` | Validates email, adds user, deletes invitation |
| `RemoveTeamMemberAction` | Can't remove owner, admin removal needs owner |
| `UpdateTeamMemberRoleAction` | No owner role change, owner-only for admin promotion |
| `CancelTeamInvitationAction` | Admin only, validates invitation belongs to team |

## Routes

```
GET    /teams/invitations/{invitation}/accept  (signed, public)
GET    /teams/create                           (auth, no team required)
POST   /teams                                  (auth, no team required)
GET    /teams                                  (auth + team)
GET    /teams/{team}                           (+ team.access)
PUT    /teams/{team}                           (+ team.access)
DELETE /teams/{team}                           (+ team.access)
POST   /teams/{team}/switch
POST   /teams/{team}/leave
GET    /members
GET    /members/create
POST   /members
GET    /members/{user}/edit                    (+ member.team)
PUT    /members/{user}                         (+ member.team)
DELETE /members/{user}                         (+ member.team)
DELETE /members/invitations/{invitation}       (+ resource.team)
POST   /members/invitations/{invitation}/resend (+ resource.team)
```

## Config: `config/stollstack-teams.php`

```php
'roles' => ['administrator', 'developer', 'member'],
'default_role' => 'member',
'owner_role' => 'administrator',
'models' => [
    'team' => Team::class,
    'invitation' => TeamInvitation::class,
],
```

## Modifying

- **Add new action**: create class in `src/Actions/`, inject in controller
- **Add team role**: edit `config/stollstack-teams.php` roles array
- **Custom Team model**: extend `Team`, set in config `models.team`
- **Add middleware**: new class in `Http/Middleware/`, register in `middlewareAliases()`
- **Modify routes**: edit `routes/web.php` (wrapped in `Route::middleware('web')`)
- **Add DTO field**: edit the DTO class, update `fromModel()` static factory
