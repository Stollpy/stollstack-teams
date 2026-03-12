<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams;

use Illuminate\Support\Facades\Route;
use StollStack\Feature\Concerns\HasConfigurableMiddleware;
use StollStack\Feature\Feature;
use StollStack\Feature\Teams\Http\Middleware\EnsureMemberBelongsToTeam;
use StollStack\Feature\Teams\Http\Middleware\EnsureResourceBelongsToTeam;
use StollStack\Feature\Teams\Http\Middleware\EnsureTeamAccess;
use StollStack\Feature\Teams\Http\Middleware\EnsureTeamSelected;

class TeamsFeature extends Feature
{
    use HasConfigurableMiddleware;

    public function name(): string
    {
        return 'teams';
    }

    public function middlewareAliases(): array
    {
        return [
            'team.selected' => EnsureTeamSelected::class,
            'team.access' => EnsureTeamAccess::class,
            'resource.team' => EnsureResourceBelongsToTeam::class,
            'member.team' => EnsureMemberBelongsToTeam::class,
        ];
    }

    public function menuItems(string $menu): array
    {
        if ($menu !== 'system') {
            return [];
        }

        if (! class_exists(\StollStack\Feature\Menu\Components\MenuItem::class)) {
            return [];
        }

        return [
            \StollStack\Feature\Menu\Components\MenuItem::make(
                label: 'Members',
                icon: 'group',
                href: '/members',
                role: 'administrator',
            ),
        ];
    }

    protected static function defaultMiddleware(): array
    {
        return ['auth', 'verified', '2fa', 'team.selected'];
    }

    protected function registerRoutes(): void
    {
        Route::middleware('web')->group(__DIR__.'/../routes/web.php');
    }

    public static function authMiddleware(): array
    {
        return array_values(array_diff(
            self::getMiddleware(),
            ['2fa', 'team.selected']
        ));
    }
}
