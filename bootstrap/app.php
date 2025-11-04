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
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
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
