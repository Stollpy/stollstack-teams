<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTeamSelected
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        if (! $user->hasTeam()) {
            return $request->expectsJson()
                ? response()->json(['message' => 'No team available. Please create a team.'], 403)
                : redirect()->route('teams.create');
        }

        if (! $user->currentTeam) {
            $user->switchTeam($user->allTeams()->first());
        }

        if ($user->current_team_id && ! $user->belongsToTeam($user->currentTeam)) {
            $user->switchTeam($user->allTeams()->first());
        }

        return $next($request);
    }
}
