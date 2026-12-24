<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class NexusAcademyAuthController extends Controller
{
    /**
     * Mostrar formulario de login
     */
    public function showLoginForm()
    {
        // Si el usuario ya está autenticado, redirigir al dashboard
        if (Auth::guard('nexus_academy')->check()) {
            return redirect()->route('nexus_academy.dashboard');
        }
        
        return view('NexusAcademy.auth.login');
    }

    /**
     * Procesar login
     */
    public function login(Request $request)
    {
        // Asegurar que la sesión esté iniciada antes de validar
        if (!$request->hasSession()) {
            $request->session()->start();
        }
        
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('nexus_academy')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::guard('nexus_academy')->user();

            // Verificar si el email está verificado
            if (!$user->hasVerifiedEmail()) {
                return redirect()->route('nexus_academy.email.verification.required')
                    ->with('status', 'Por favor verifica tu correo electrónico para continuar.');
            }

            // Obtener el nombre completo del usuario para el mensaje de bienvenida
            $nombreCompleto = trim($user->name . ' ' . ($user->apellido_paterno ?? '') . ' ' . ($user->apellido_materno ?? ''));
            
            // Redirigir al dashboard principal para todos los roles con mensaje de bienvenida
            return redirect()->intended(route('nexus_academy.dashboard'))
                ->with('welcome_message', $nombreCompleto);
        }

        throw ValidationException::withMessages([
            'email' => __('Las credenciales proporcionadas no son correctas.'),
        ]);
    }

    /**
     * Mostrar formulario de registro
     */
    public function showRegisterForm()
    {
        // Si el usuario ya está autenticado, redirigir al dashboard
        if (Auth::guard('nexus_academy')->check()) {
            return redirect()->route('nexus_academy.dashboard');
        }
        
        return view('NexusAcademy.auth.register');
    }

    /**
     * Procesar registro
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'apellido_paterno' => ['required', 'string', 'max:255'],
            'apellido_materno' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'apellido_paterno' => $validated['apellido_paterno'],
            'apellido_materno' => $validated['apellido_materno'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'rol' => 'usuario', // Valor permitido por la constraint de PostgreSQL
            'status' => 'activo', // Estado por defecto
        ]);

        // Enviar email de verificación (usa la notificación personalizada)
        $user->sendEmailVerificationNotification();

        // Iniciar sesión
        Auth::guard('nexus_academy')->login($user);

        return redirect()->route('nexus_academy.dashboard');
    }

    /**
     * Mostrar formulario de recuperación de contraseña
     */
    public function showForgotPasswordForm()
    {
        return view('NexusAcademy.auth.forgot-password');
    }

    /**
     * Enviar enlace de recuperación
     */
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::broker('users')->sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(['status' => __($status)]);
        }

        throw ValidationException::withMessages([
            'email' => __($status),
        ]);
    }

    /**
     * Mostrar formulario de restablecimiento
     */
    public function showResetPasswordForm(Request $request, $token)
    {
        return view('NexusAcademy.auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    /**
     * Procesar restablecimiento de contraseña
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::broker('users')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('nexus_academy.login')->with('status', __($status));
        }

        throw ValidationException::withMessages([
            'email' => __($status),
        ]);
    }

    /**
     * Mostrar página de verificación requerida
     */
    public function showEmailVerificationRequired()
    {
        return view('NexusAcademy.auth.email-verification-required');
    }

    /**
     * Reenviar email de verificación
     */
    public function resendVerificationEmail(Request $request)
    {
        if ($request->user('nexus_academy')->hasVerifiedEmail()) {
            return redirect()->route('nexus_academy.dashboard');
        }

        $request->user('nexus_academy')->sendEmailVerificationNotification();

        return back()->with('status', 'Enlace de verificación enviado.');
    }

    /**
     * Actualizar perfil del usuario
     */
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'apellido_paterno' => ['nullable', 'string', 'max:255'],
            'apellido_materno' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        $user = Auth::guard('nexus_academy')->user();

        // Verificar que el email no esté siendo usado por otro usuario
        if ($validated['email'] !== $user->email) {
            $request->validate([
                'email' => ['unique:users,email,' . $user->id],
            ]);
        }

        $user->update([
            'name' => $validated['name'],
            'apellido_paterno' => $validated['apellido_paterno'] ?? null,
            'apellido_materno' => $validated['apellido_materno'] ?? null,
            'email' => $validated['email'],
        ]);

        $redirectTo = $request->input('redirect_to', 'nexus_academy.profile.show');
        
        return redirect()->route($redirectTo)->with('status', 'Perfil actualizado correctamente.');
    }

    /**
     * Actualizar contraseña del usuario
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::guard('nexus_academy')->user();

        // Verificar que la contraseña actual sea correcta
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'La contraseña actual no es correcta.',
            ]);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        $redirectTo = $request->input('redirect_to', 'nexus_academy.profile.show');
        
        return redirect()->route($redirectTo)->with('password_status', 'Contraseña actualizada correctamente.');
    }

    /**
     * Cerrar sesión
     */
    public function logout(Request $request)
    {
        Auth::guard('nexus_academy')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('nexus_academy.login');
    }

    /**
     * Redirect to Google OAuth
     * TODO: Implement Google OAuth using Laravel Socialite
     * Install: composer require laravel/socialite
     * Configure: Add GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET to .env
     */
    public function redirectToGoogle()
    {
        // Placeholder - implement with Laravel Socialite
        return redirect()->route('nexus_academy.login')->with('error', 'Autenticación con Google no está disponible actualmente. Por favor, use el formulario de inicio de sesión.');
    }

    /**
     * Handle Google OAuth callback
     * TODO: Implement Google OAuth callback using Laravel Socialite
     */
    public function handleGoogleCallback()
    {
        // Placeholder - implement with Laravel Socialite
        return redirect()->route('nexus_academy.login')->with('error', 'Autenticación con Google no está disponible actualmente. Por favor, use el formulario de inicio de sesión.');
    }
}

