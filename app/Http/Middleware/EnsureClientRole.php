<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClientRole
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(auth()->check(), 401);
        abort_unless(session('user_role') === 'CLIENT', 403, "Accès réservé aux clients.");

        return $next($request);
    }
}
