<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = auth('nexus_academy')->user();

        // Si no hay usuario autenticado, redirigir al login
        if (!$user) {
            return redirect()->route('nexus_academy.login')->with('error', 'Debes iniciar sesión para acceder a esta página.');
        }

        // Si el usuario está inactivo, no permitir acceso
        if (!$user->isActivo()) {
            Auth::guard('nexus_academy')->logout();
            return redirect()->route('nexus_academy.login')->with('error', 'Tu cuenta está inactiva. Contacta al administrador.');
        }

        // Si no se especificaron roles, permitir acceso a cualquier usuario autenticado
        if (empty($roles)) {
            return $next($request);
        }

        // Verificar si el usuario tiene alguno de los roles permitidos
        $userRol = $user->rol;
        
        if (in_array($userRol, $roles)) {
            return $next($request);
        }

        // Si no tiene el rol necesario, denegar acceso
        abort(403, 'No tienes permisos para acceder a esta página. Se requiere uno de los siguientes roles: ' . implode(', ', $roles));
    }
}

