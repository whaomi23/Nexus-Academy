<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Registrar middleware de roles
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'verified.nexus_academy' => \App\Http\Middleware\EnsureEmailIsVerifiedNexusAcademy::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Manejar error 419 (CSRF Token Mismatch) para rutas de Nexus Academy
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, $request) {
            // Verificar si es una ruta de Nexus Academy
            $isNexusAcademyRoute = $request->is('nexus-academy/*') || $request->is('nexus-academy');
            
            if ($isNexusAcademyRoute) {
                // Si es una petición POST al login, redirigir al login con mensaje
                if ($request->is('nexus-academy/login') && $request->isMethod('post')) {
                    return redirect()->route('nexus_academy.login')
                        ->withInput($request->except('_token', 'password'))
                        ->with('error', 'Tu sesión ha expirado. Por favor, intenta iniciar sesión nuevamente.');
                }
                
                // Para otras rutas de Nexus Academy, redirigir al login
                return redirect()->route('nexus_academy.login')
                    ->with('error', 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.');
            }
            
            // Para otras rutas, usar el comportamiento predeterminado
            return null;
        });
        
        // También manejar HttpException 419 (por si se lanza como HttpException)
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, $request) {
            if ($e->getStatusCode() === 419) {
                $isNexusAcademyRoute = $request->is('nexus-academy/*') || $request->is('nexus-academy');
                
                if ($isNexusAcademyRoute) {
                    if ($request->is('nexus-academy/login') && $request->isMethod('post')) {
                        return redirect()->route('nexus_academy.login')
                            ->withInput($request->except('_token', 'password'))
                            ->with('error', 'Tu sesión ha expirado. Por favor, intenta iniciar sesión nuevamente.');
                    }
                    
                    return redirect()->route('nexus_academy.login')
                        ->with('error', 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.');
                }
            }
            
            return null;
        });
        
        // Redirigir a Nexus Academy login cuando el usuario no está autenticado en su guard
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, $request) {
            // Verificar si es una ruta de Nexus Academy
            $isNexusAcademyRoute = $request->is('nexus-academy/*') || $request->is('nexus-academy');
            
            // Rutas públicas que NO requieren autenticación
            $publicRoutes = [
                'nexus-academy', // Ruta raíz
                'nexus-academy/contacto',
                'nexus-academy/contacto/exito',
                'nexus-academy/contacto-formulario',
                'nexus-academy/subscriptions',
                'nexus-academy/login',
                'nexus-academy/register',
                'nexus-academy/forgot-password',
                'nexus-academy/reset-password',
                'nexus-academy/auth/google',
                'nexus-academy/auth/google/callback',
                'nexus-academy/nosotros',
                'nexus-academy/materias-educativas',
                'nexus-academy/caracteristicas-administrativas',
                'nexus-academy/blog-descargas',
                'nexus-academy/articulos',
                'nexus-academy/articulos/*', // Artículos individuales (lectura pública)
            ];
            
            // Si es una ruta pública, no redirigir al login
            foreach ($publicRoutes as $publicRoute) {
                if ($request->is($publicRoute) || $request->is($publicRoute . '/*')) {
                    return null; // Dejar que Laravel maneje la excepción normalmente
                }
            }
            
            // Verificar los guards que fallaron
            $guards = $e->guards();
            $isNexusAcademyGuard = in_array('nexus_academy', $guards);
            
            // Si es una ruta de Nexus Academy o falla su guard, redirigir al login
            if ($isNexusAcademyRoute || $isNexusAcademyGuard || (empty($guards) && $isNexusAcademyRoute)) {
                // Usar reflection para modificar la ruta de redirección en la excepción
                try {
                    $reflection = new \ReflectionClass($e);
                    if ($reflection->hasProperty('redirectTo')) {
                        $property = $reflection->getProperty('redirectTo');
                        $property->setAccessible(true);
                        $property->setValue($e, route('nexus_academy.login'));
                    }
                } catch (\Exception $reflectionException) {
                    // Si falla la reflexión, simplemente redirigir
                }
                
                return redirect()->route('nexus_academy.login')->with('error', 'Debes iniciar sesión para acceder a esta página.');
            }
            
            // Para otras rutas, usar el comportamiento predeterminado
            return null;
        });
        
        // Sanitize exception messages to prevent UTF-8 encoding errors
        $exceptions->render(function (\Throwable $e, $request) {
            // Sanitize the exception message before rendering
            // This prevents JSON encoding errors when Laravel tries to display the exception
            try {
                $reflection = new \ReflectionClass($e);
                
                // Try to sanitize the message property
                if ($reflection->hasProperty('message')) {
                    $messageProperty = $reflection->getProperty('message');
                    $messageProperty->setAccessible(true);
                    $originalMessage = $messageProperty->getValue($e);
                    
                    if (is_string($originalMessage)) {
                        // Sanitize the message
                        $sanitized = \App\Helpers\Utf8Helper::sanitize($originalMessage);
                        if ($sanitized !== $originalMessage && $sanitized !== null) {
                            $messageProperty->setValue($e, $sanitized);
                        }
                    }
                }
                
                // Also sanitize the previous exception if it exists
                if ($reflection->hasProperty('previous') && $e->getPrevious() !== null) {
                    $previousException = $e->getPrevious();
                    if ($previousException instanceof \Throwable) {
                        // Recursively sanitize previous exceptions
                        try {
                            $prevReflection = new \ReflectionClass($previousException);
                            if ($prevReflection->hasProperty('message')) {
                                $prevMessageProperty = $prevReflection->getProperty('message');
                                $prevMessageProperty->setAccessible(true);
                                $prevOriginalMessage = $prevMessageProperty->getValue($previousException);
                                if (is_string($prevOriginalMessage)) {
                                    $prevSanitized = \App\Helpers\Utf8Helper::sanitize($prevOriginalMessage);
                                    if ($prevSanitized !== $prevOriginalMessage && $prevSanitized !== null) {
                                        $prevMessageProperty->setValue($previousException, $prevSanitized);
                                    }
                                }
                            }
                        } catch (\Exception $prevException) {
                            // Ignore errors in sanitizing previous exceptions
                        }
                    }
                }
            } catch (\Exception $reflectionException) {
                // If reflection fails, continue with original exception
                // This is a non-critical operation
            }
            
            return null; // Let Laravel handle the rest of the rendering
        });
    })->create();
