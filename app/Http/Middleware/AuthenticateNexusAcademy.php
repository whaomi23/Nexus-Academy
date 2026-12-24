<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateNexusAcademy
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth('nexus_academy')->check()) {
            throw new AuthenticationException('Unauthenticated.', ['nexus_academy'], route('nexus_academy.login'));
        }

        return $next($request);
    }
}
