# Installation

## Install the Package

```bash
composer require stollstack/teams
```

The service provider is auto-discovered.

## Publish Configuration

```bash
php artisan vendor:publish --tag=stollstack-teams-config
```

This publishes `config/stollstack-teams.php`.

## Publish & Run Migrations

```bash
php artisan vendor:publish --tag=stollstack-teams-migrations
php artisan migrate
```

This creates:
- `teams` table
- `team_user` pivot table
- `team_invitations` table
- `current_team_id` column on `users`

> Migrations run automatically without publishing. Publish only if you need to customize them.

## User Model Setup

Implement `HasTeams` and use the `InteractsWithTeams` trait:

```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use StollStack\Feature\Teams\Contracts\HasTeams;
use StollStack\Feature\Teams\Concerns\InteractsWithTeams;

class User extends Authenticatable implements HasTeams
{
    use InteractsWithTeams;
}
```

## Activate the Feature

In your `AppServiceProvider`:

```php
use StollStack\Feature\Teams\TeamsFeature;

public function boot(): void
{
    app(TeamsFeature::class)->activate();
}
```

This registers routes, middleware aliases, and (if `stollstack/menu` is installed) a "Members" menu item in the `system` section.

## Optional: Menu Integration

Install `stollstack/menu` to have the Teams feature automatically register its menu items:

```bash
composer require stollstack/menu
```
