<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || $user->estado !== 'activo') {
            abort(Response::HTTP_FORBIDDEN, 'Acceso no autorizado.');
        }

        if (! empty($roles) && ! in_array($user->rol, $roles, true)) {
            abort(Response::HTTP_FORBIDDEN, 'No tiene permisos para acceder a esta sección.');
        }

        return $next($request);
    }
}
