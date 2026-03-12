# Configuration

After publishing, the config lives at `config/stollstack-teams.php`.

## Roles

```php
'roles' => ['administrator', 'developer', 'member'],
```

Available roles for team members. Used for validation when inviting or updating members.

## Default Role

```php
'default_role' => 'member',
```

The role assigned to new members when no role is specified.

## Owner Role

```php
'owner_role' => 'administrator',
```

The role that grants full management permissions. Users with this role (or the team owner) can manage the team, invite/remove members, and change roles.

## Models

```php
'models' => [
    'team' => StollStack\Feature\Teams\Models\Team::class,
    'invitation' => StollStack\Feature\Teams\Models\TeamInvitation::class,
],
```

Override these to use custom models:

```php
'models' => [
    'team' => App\Models\Team::class,
    'invitation' => App\Models\TeamInvitation::class,
],
```

Custom models should extend the package models or replicate their behavior.

## Customizing Middleware

The `TeamsFeature` uses `HasConfigurableMiddleware`. The default stack is:

```php
['auth', 'verified', '2fa', 'team.selected']
```

Customize in your `AppServiceProvider::register()`:

```php
use StollStack\Feature\Teams\TeamsFeature;

// Remove 2FA requirement
TeamsFeature::withoutMiddleware('2fa');

// Add rate limiting
TeamsFeature::addMiddleware('throttle:60,1');

// Replace entirely
TeamsFeature::withMiddleware(['auth', 'verified']);
```
