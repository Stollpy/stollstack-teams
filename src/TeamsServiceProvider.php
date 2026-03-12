<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams;

use Illuminate\Support\ServiceProvider;

class TeamsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/stollstack-teams.php', 'stollstack-teams');

        $this->app->singleton(TeamsFeature::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/stollstack-teams.php' => config_path('stollstack-teams.php'),
            ], 'stollstack-teams-config');

            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'stollstack-teams-migrations');

            $this->publishes([
                __DIR__.'/../skills/' => base_path(config('stollstack.skills_path', '.cursor/skills')),
            ], 'stollstack-skills');
        }
    }
}
