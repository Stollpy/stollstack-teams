<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTeamAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Unauthorized.');
        }

        $team = $request->route('team') ?? $user->currentTeam;

        if (! $team || ! $user->belongsToTeam($team)) {
            abort(403, 'You do not have access to this team.');
        }

        return $next($request);
    }
}
