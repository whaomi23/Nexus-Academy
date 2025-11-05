<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\KibiAuthController;
use App\Http\Controllers\KibiContactController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KibiContactManagementController;
use App\Http\Controllers\KibiEmailController;
use App\Http\Controllers\KibiWhatsAppController;
use App\Http\Controllers\KibiUserManagementController;

Route::get('/', function () {
    // Si el usuario está autenticado en KIBI, mostrar el dashboard
    if (auth('kibi')->check()) {
        return view('KIBI.admin.dashboard');
    }
    return view('KIBI.home.home');
});

// Sobre nosotros
Route::get('/sobre-nosotros', function () {
    return view('pages.sobre-nosotros');
})->name('sobre-nosotros');

// Soluciones
Route::prefix('soluciones')->group(function () {
    Route::get('kibi', function () {
        return view('KIBI.home.home');
    })->name('soluciones.kibi');

    Route::get('track-safe', function () {
        return view('pages.soluciones.track-safe');
    })->name('soluciones.track-safe');
});

// Google OAuth authentication routes (outside kibi prefix to match route name expectations)
Route::prefix('kibi')->group(function () {
    Route::get('auth/google', [KibiAuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('auth/google/callback', [KibiAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

// Rutas de KIBI (Sistema Educativo)
Route::prefix('kibi')->as('kibi.')->group(function () {
    // Página "Sobre nosotros" de KIBI
    Route::get('nosotros', function () {
        return view('KIBI.nosotros.nosotros');
    })->name('nosotros');

    // Rutas públicas de autenticación - usar middleware para configurar sesión de Kibi
    // TODO: Descomentar cuando se cree el middleware kibi.session
    // Route::middleware(['kibi.session'])->group(function () {
    Route::group([], function () {
        Route::get('login', [KibiAuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [KibiAuthController::class, 'login'])->name('login.post');

        Route::get('register', [KibiAuthController::class, 'showRegisterForm'])->name('register');
        Route::post('register', [KibiAuthController::class, 'register'])->name('register.post');

        Route::get('forgot-password', [KibiAuthController::class, 'showForgotPasswordForm'])->name('password.request');
        Route::post('forgot-password', [KibiAuthController::class, 'sendResetLink'])->name('password.email');

        Route::get('reset-password/{token}', [KibiAuthController::class, 'showResetPasswordForm'])->name('password.reset');
        Route::post('reset-password', [KibiAuthController::class, 'resetPassword'])->name('password.update');

        // Verificación de email para Kibi (requiere autenticación)
        Route::middleware(['auth:kibi'])->group(function () {
            Route::get('email/verification-required', [KibiAuthController::class, 'showEmailVerificationRequired'])->name('email.verification.required');
            Route::post('email/resend', [KibiAuthController::class, 'resendVerificationEmail'])->name('email.resend');
        });
    });
    // }); // Fin de kibi.session middleware

    // Perfil - KIBI (requiere verificación de email)
    // TODO: Descomentar middlewares cuando estén creados
    // Route::middleware(['kibi.session', 'auth:kibi', 'email.verified'])->group(function () {
    Route::middleware(['auth:kibi'])->group(function () {
        Route::get('profile', function () {
            return view('KIBI.profile.show');
        })->name('profile.show');

        Route::get('profile/edit', function () {
            return view('KIBI.profile.edit');
        })->name('profile.edit');
    });
    // }); // Fin de middlewares de perfil

    // Página Home de KIBI
    Route::get('/', function () {
        return view('KIBI.home.home');
    })->name('home');

    // Formulario de contacto KIBI (para usuarios de marketing)
    Route::get('contacto', [KibiContactController::class, 'show'])->name('contact.show');
    Route::post('contacto', [KibiContactController::class, 'store'])->name('contact.store');
    Route::get('contacto/exito', [KibiContactController::class, 'success'])->name('contact.success');

    // Vista independiente de contacto
    Route::get('contacto-formulario', function () {
        return view('KIBI.contacto');
    })->name('contact.form');

    // Rutas protegidas de KIBI - usar guardia 'kibi' y middleware de sesión
    // TODO: Descomentar middlewares cuando estén creados
    // Route::middleware(['kibi.session', 'auth:kibi', 'email.verified'])->group(function () {
    Route::middleware(['auth:kibi'])->group(function () {
        Route::get('dashboard', function () {
            return view('KIBI.admin.dashboard');
        })->name('dashboard');

        // Rutas de artículos de KIBI (requieren autenticación - accesibles para todos)
        Route::get('articulos', [MarketingController::class, 'catalogo'])->name('articulos.catalogo');
        Route::get('articulos/{articulo:slug}', [MarketingController::class, 'ver'])->name('articulos.ver');

        // Rutas de administración de artículos de KIBI (solo para marketing)
        // TODO: Descomentar cuando se cree el middleware role:marketing
        // Route::middleware(['role:marketing'])->group(function () {
        Route::middleware(['auth:kibi'])->group(function () {
            Route::get('articulos-admin', [MarketingController::class, 'adminIndex'])->name('articulos.admin');
            Route::post('articulos', [MarketingController::class, 'store'])->name('articulos.store');
            Route::get('articulos/{articulo}/edit', [MarketingController::class, 'edit'])->name('articulos.edit');
            Route::put('articulos/{articulo}', [MarketingController::class, 'update'])->name('articulos.update');
            Route::delete('articulos/{articulo}', [MarketingController::class, 'destroy'])->name('articulos.destroy');
            Route::post('articulos/upload-image', [MarketingController::class, 'uploadImage'])->name('articulos.uploadImage');
            Route::post('articulos/delete-image', [MarketingController::class, 'deleteImage'])->name('articulos.deleteImage');
        });
        // }); // Fin de role:marketing middleware

        // Solicitar rol de marketing (disponible para usuarios normales)
        Route::post('solicitar-marketing', [UserController::class, 'solicitarRolMarketing'])->name('solicitar.marketing');

        // Gestión de contactos (solo para usuarios de marketing)
        // TODO: Descomentar cuando se cree el middleware role:marketing
        // Route::middleware(['role:marketing'])->group(function () {
        Route::middleware(['auth:kibi'])->group(function () {
            Route::get('contactos-solicitudes', [KibiContactManagementController::class, 'index'])->name('contacts.index');
            Route::get('contactos-solicitudes/{contacto}', [KibiContactManagementController::class, 'show'])->name('contacts.show');
            Route::post('contactos-solicitudes/{contacto}/status', [KibiContactManagementController::class, 'updateStatus'])->name('contacts.update-status');
            Route::post('contactos-solicitudes/{contacto}/contacted', [KibiContactManagementController::class, 'markAsContacted'])->name('contacts.mark-contacted');
            Route::delete('contactos-solicitudes/{contacto}', [KibiContactManagementController::class, 'destroy'])->name('contacts.destroy');
            Route::get('contactos-solicitudes/export/csv', [KibiContactManagementController::class, 'export'])->name('contact.export');

            // Envío de emails
            Route::get('contactos-solicitudes/{contacto}/email', [KibiEmailController::class, 'show'])->name('contacts.email.show');
            Route::post('contactos-solicitudes/{contacto}/email', [KibiEmailController::class, 'send'])->name('contacts.email.send');

            // Envío de WhatsApp
            Route::get('contactos-solicitudes/{contacto}/whatsapp', [KibiWhatsAppController::class, 'show'])->name('contacts.whatsapp.show');
            Route::post('contactos-solicitudes/{contacto}/whatsapp', [KibiWhatsAppController::class, 'send'])->name('contacts.whatsapp.send');
        });
        // }); // Fin de role:marketing middleware

        // Gestión de usuarios (solo para marketing)
        // TODO: Descomentar cuando se cree el middleware role:marketing
        // Route::middleware(['role:marketing'])->group(function () {
        Route::middleware(['auth:kibi'])->group(function () {
            Route::get('usuarios', [KibiUserManagementController::class, 'index'])->name('usuarios.index');
            Route::get('usuarios/{usuario}', [KibiUserManagementController::class, 'show'])->name('usuarios.show');
            Route::post('usuarios/{usuario}/actualizar-rol', [KibiUserManagementController::class, 'updateRole'])->name('usuarios.update-role');
            Route::post('usuarios/{usuario}/toggle-estado', [KibiUserManagementController::class, 'toggleStatus'])->name('usuarios.toggle-status');
        });
        // }); // Fin de role:marketing middleware

        // Solicitudes de marketing (para marketing y administradores)
        // TODO: Descomentar cuando se cree el middleware role
        // Route::middleware(['role:marketing,administrador'])->group(function () {
        Route::middleware(['auth:kibi'])->group(function () {
            Route::get('solicitudes-marketing', [KibiUserManagementController::class, 'solicitudesMarketing'])->name('solicitudes.marketing');
            Route::post('solicitudes-marketing/{usuario}/aprobar', [KibiUserManagementController::class, 'aprobarSolicitudMarketing'])->name('solicitudes.marketing.aprobar');
            Route::post('solicitudes-marketing/{usuario}/rechazar', [KibiUserManagementController::class, 'rechazarSolicitudMarketing'])->name('solicitudes.marketing.rechazar');
        });
        // }); // Fin de role middleware

        Route::post('logout', [KibiAuthController::class, 'logout'])->name('logout');
    });
    // }); // Fin de middlewares de rutas protegidas
});

// Rutas de prueba para ver las vistas de error
Route::get('error/404', function () {
    abort(404);
});

Route::get('error/500', function () {
    abort(500);
});

Route::get('error/403', function () {
    abort(403);
});

Route::get('error/419', function () {
    abort(419);
});
