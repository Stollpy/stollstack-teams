<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMemberBelongsToTeam
{
    public function handle(Request $request, Closure $next): Response
    {
        $currentUser = $request->user();
        $targetUser = $request->route('user');

        if (! $currentUser || ! $targetUser) {
            abort(403, 'Unauthorized.');
        }

        $team = $currentUser->currentTeam;

        if (! $team || ! $team->hasUser($targetUser)) {
            abort(403, 'This member does not belong to the current team.');
        }

        return $next($request);
    }
}
