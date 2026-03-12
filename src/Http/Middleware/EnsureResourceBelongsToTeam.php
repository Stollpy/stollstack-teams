<?php

declare(strict_types=1);

namespace StollStack\Feature\Teams\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use StollStack\Feature\Teams\Concerns\WithTeam;
use Symfony\Component\HttpFoundation\Response;

class EnsureResourceBelongsToTeam
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user?->currentTeam) {
            abort(403, 'No team selected.');
        }

        foreach ($request->route()->parameters() as $parameter) {
            if (! is_object($parameter)) {
                continue;
            }

            if (! in_array(WithTeam::class, class_uses_recursive($parameter), true)) {
                continue;
            }

            if (! $parameter->belongsToTeam($user->currentTeam)) {
                abort(403, 'This resource does not belong to your current team.');
            }
        }

        return $next($request);
    }
}
