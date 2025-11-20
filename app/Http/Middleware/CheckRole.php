<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!$request->user()) {
            abort(403, 'No autenticado');
        }

        // SuperAdmin tiene acceso a todo
        if ($request->user()->isSuperAdmin()) {
            return $next($request);
        }

        // Verificar si el usuario tiene uno de los roles permitidos
        if ($request->user()->hasAnyRole($roles)) {
            return $next($request);
        }

        abort(403, 'No tienes permisos para acceder a esta sección');
    }
}
