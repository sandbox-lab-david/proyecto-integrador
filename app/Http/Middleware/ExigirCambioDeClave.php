<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExigirCambioDeClave
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->debe_cambiar_clave || $request->routeIs('clave.*', 'logout')) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            abort(403, 'Primero crea tu nueva contraseña.');
        }

        return redirect()->route('clave.editar');
    }
}
