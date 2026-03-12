<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Tests;

use PHPUnit\Framework\Attributes\Test;
use StollStack\Feature\Teams\TeamsFeature;

class TeamsFeatureTest extends TestCase
{
    #[Test]
    public function name_returns_teams(): void
    {
        $feature = $this->app->make(TeamsFeature::class);

        $this->assertSame('teams', $feature->name());
    }

    #[Test]
    public function middleware_aliases_registers_all_four_aliases(): void
    {
        $feature = $this->app->make(TeamsFeature::class);

        $aliases = $feature->middlewareAliases();

        $this->assertArrayHasKey('team.selected', $aliases);
        $this->assertArrayHasKey('team.access', $aliases);
        $this->assertArrayHasKey('resource.team', $aliases);
        $this->assertArrayHasKey('member.team', $aliases);
    }

    #[Test]
    public function default_middleware_returns_expected_stack(): void
    {
        TeamsFeature::resetMiddleware();

        $this->assertSame(
            ['auth', 'verified', '2fa', 'team.selected'],
            TeamsFeature::getMiddleware()
        );
    }

    #[Test]
    public function auth_middleware_excludes_2fa_and_team_selected(): void
    {
        TeamsFeature::resetMiddleware();

        $auth = TeamsFeature::authMiddleware();

        $this->assertNotContains('2fa', $auth);
        $this->assertNotContains('team.selected', $auth);
        $this->assertContains('auth', $auth);
        $this->assertContains('verified', $auth);
    }
}
