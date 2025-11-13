<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\KibiAuthController;
use App\Http\Controllers\KibiContactController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KibiContactManagementController;
use App\Http\Controllers\KibiEmailController;
use App\Http\Controllers\KibiWhatsAppController;
use App\Http\Controllers\KibiUserManagementController;
use App\Http\Controllers\SubscriptionController;

Route::get('/', function () {
    // Si el usuario está autenticado en el guard "kibi", redirigir al dashboard
    if (Auth::guard('kibi')->check()) {
        return redirect()->route('kibi.dashboard');
    }
    // Si no está autenticado, mostrar la vista de inicio
    return view('KIBI.home.home');
});

// Sobre nosotros
Route::get('/sobre-nosotros', function () {
    return view('pages.sobre-nosotros');
})->name('sobre-nosotros');

// Google OAuth authentication routes (outside kibi prefix to match route name expectations)
Route::prefix('kibi')->group(function () {
    Route::get('auth/google', [KibiAuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('auth/google/callback', [KibiAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

// Rutas de KIBI (Sistema Educativo)
Route::prefix('kibi')->as('kibi.')->group(function () {

    // ============================================
    // RUTAS PÚBLICAS (Sin autenticación)
    // ============================================

    Route::get('nosotros', function () {
        return view('KIBI.nosotros.nosotros');
    })->name('nosotros');

    Route::get('/', function () {
        return view('KIBI.home.home');
    })->name('home');

    Route::get('materias-educativas', function () {
        return view('KIBI.educational.subjects');
    })->name('educational.subjects');

    Route::get('caracteristicas-administrativas', function () {
        return view('KIBI.administrative.features');
    })->name('administrative.features');

    Route::get('blog-descargas', [MarketingController::class, 'blogDescargas'])->name('blog.descargas');
    Route::get('articulos/{articulo:slug}/descargar-pdf', [MarketingController::class, 'descargarPDF'])->name('articulos.descargar-pdf');
    Route::get('articulos/{articulo:slug}', [MarketingController::class, 'ver'])->name('articulos.ver');

    // Rutas de autenticación públicas
    Route::get('login', [KibiAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [KibiAuthController::class, 'login'])->name('login.post');

    Route::get('register', [KibiAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [KibiAuthController::class, 'register'])->name('register.post');

    Route::get('forgot-password', [KibiAuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('forgot-password', [KibiAuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('reset-password/{token}', [KibiAuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('reset-password', [KibiAuthController::class, 'resetPassword'])->name('password.update');

    // Rutas públicas de contacto (Sin restricción de rol)
    Route::get('contacto', [KibiContactController::class, 'show'])->name('contact.show');
    Route::post('contacto', [KibiContactController::class, 'store'])->name('contact.store');
    Route::post('contacto-home', [KibiContactController::class, 'storeHome'])->name('contact.storeHome');
    Route::get('contacto/exito', [KibiContactController::class, 'success'])->name('contact.success');

    // Vista independiente de contacto
    Route::get('contacto-formulario', function () {
        return view('KIBI.contacto');
    })->name('contact.form');

    // Rutas públicas de suscripciones
    Route::post('subscriptions', [SubscriptionController::class, 'store'])->name('subscriptions.store');

    // ============================================
    // RUTAS AUTENTICADAS (Cualquier usuario autenticado)
    // ============================================

    Route::middleware(['auth:kibi'])->group(function () {

        // Verificación de email (sin verificación requerida para acceder)
        Route::get('email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
            $request->fulfill();
            return redirect()->route('kibi.dashboard')->with('status', 'Email verificado correctamente.');
        })->middleware(['signed', 'throttle:6,1'])->name('verification.verify');

        Route::get('email/verification-required', [KibiAuthController::class, 'showEmailVerificationRequired'])->name('email.verification.required');
        Route::post('email/resend', [KibiAuthController::class, 'resendVerificationEmail'])->name('email.resend');

        // Rutas que requieren verificación de email
        Route::middleware(['verified.kibi'])->group(function () {
            // Perfil de usuario (requiere email verificado)
            Route::get('profile', function () {
                return view('KIBI.profile.show');
            })->name('profile.show');

            Route::get('profile/edit', function () {
                return view('KIBI.profile.edit');
            })->name('profile.edit');

            Route::put('profile', [KibiAuthController::class, 'updateProfile'])->name('profile.update');
            Route::put('profile/password', [KibiAuthController::class, 'updatePassword'])->name('profile.password.update');

            // Dashboard (requiere email verificado)
            Route::get('dashboard', [KibiContactManagementController::class, 'dashboard'])->name('dashboard');

            // Artículos - Lectura (requieren email verificado)
            Route::get('articulos', [MarketingController::class, 'catalogo'])->name('articulos.catalogo');

            // Solicitar rol de marketing (requiere email verificado)
            Route::post('solicitar-marketing', [UserController::class, 'solicitarRolMarketing'])->name('solicitar.marketing');
        });
    });

    // ============================================
    // RUTAS SOLO PARA MARKETING Y ADMINISTRADORES
    // (Requieren email verificado)
    // ============================================

    Route::middleware(['auth:kibi', 'verified.kibi', 'role:marketing,administrador'])->group(function () {

        // Administración de artículos
        Route::get('articulos-admin', [MarketingController::class, 'adminIndex'])->name('articulos.admin');
        Route::post('articulos', [MarketingController::class, 'store'])->name('articulos.store');
        Route::get('articulos/{articulo}/edit', [MarketingController::class, 'edit'])->name('articulos.edit');
        Route::put('articulos/{articulo}', [MarketingController::class, 'update'])->name('articulos.update');
        Route::delete('articulos/{articulo}', [MarketingController::class, 'destroy'])->name('articulos.destroy');
        Route::post('articulos/upload-image', [MarketingController::class, 'uploadImage'])->name('articulos.uploadImage');
        Route::post('articulos/delete-image', [MarketingController::class, 'deleteImage'])->name('articulos.deleteImage');

        // Gestión de contactos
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

        // Gestión de usuarios
        Route::get('usuarios', [KibiUserManagementController::class, 'index'])->name('usuarios.index');
        Route::get('usuarios/{usuario}', [KibiUserManagementController::class, 'show'])->name('usuarios.show');
        Route::get('usuarios/{usuario}/solicitud-marketing', [KibiUserManagementController::class, 'getSolicitudMarketing'])->name('usuarios.solicitud-marketing');
        Route::post('usuarios/{usuario}/actualizar-rol', [KibiUserManagementController::class, 'updateRole'])->name('usuarios.update-role');
        Route::post('usuarios/{usuario}/toggle-estado', [KibiUserManagementController::class, 'toggleStatus'])->name('usuarios.toggle-status');

        // Solicitudes de marketing
        Route::get('solicitudes-marketing', [KibiUserManagementController::class, 'solicitudesMarketing'])->name('solicitudes.marketing');
        Route::post('solicitudes-marketing/{usuario}/aprobar', [KibiUserManagementController::class, 'aprobarSolicitudMarketing'])->name('solicitudes.marketing.aprobar');
        Route::post('solicitudes-marketing/{usuario}/rechazar', [KibiUserManagementController::class, 'rechazarSolicitudMarketing'])->name('solicitudes.marketing.rechazar');
    });

    // ============================================
    // RUTAS SOLO PARA ADMINISTRADORES
    // ============================================

    Route::middleware(['auth:kibi', 'verified.kibi', 'role:administrador'])->group(function () {
        // Gestión de suscripciones (solo administradores)
        Route::get('subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::get('subscriptions/{subscription}/send-email', [SubscriptionController::class, 'showSendEmail'])->name('subscriptions.send-email');
        Route::post('subscriptions/{subscription}/send-email', [SubscriptionController::class, 'sendEmail'])->name('subscriptions.send-email.post');
        Route::post('subscriptions/{subscription}/get-template-html', [SubscriptionController::class, 'getTemplateHtml'])->name('subscriptions.get-template-html');
        Route::post('subscriptions/{subscription}/preview-email', [SubscriptionController::class, 'previewEmail'])->name('subscriptions.preview-email');
        Route::post('subscriptions/send-bulk-email', [SubscriptionController::class, 'sendBulkEmail'])->name('subscriptions.send-bulk-email');
        Route::delete('subscriptions/{subscription}', [SubscriptionController::class, 'destroy'])->name('subscriptions.destroy');
    });

    // ============================================
    // RUTAS AUTENTICADAS SIN VERIFICACIÓN DE EMAIL
    // ============================================

    Route::middleware(['auth:kibi'])->group(function () {
        // Logout (no requiere verificación de email)
        Route::post('logout', [KibiAuthController::class, 'logout'])->name('logout');
    });
});
