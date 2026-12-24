<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmailIsVerifiedNexusAcademy
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('nexus_academy');

        if (!$user) {
            return redirect()->route('nexus_academy.login');
        }

        if (!$user->hasVerifiedEmail()) {
            return redirect()->route('nexus_academy.email.verification.required')
                ->with('status', 'Por favor verifica tu correo electrónico para continuar.');
        }

        return $next($request);
    }
}

