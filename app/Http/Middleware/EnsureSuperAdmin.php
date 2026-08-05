<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureSuperAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // TODO: brancher l'auth réelle plus tard :
        // if (!auth()->check() || !auth()->user()->is_superuser) {
        //     abort(403);
        // }

        return $next($request);
    }
}