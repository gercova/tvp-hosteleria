<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (!$user || !in_array($user->rol, $roles)) {
            abort(403, 'No tienes permisos para acceder a este modulo.');
        }
        return $next($request);
    }
}
