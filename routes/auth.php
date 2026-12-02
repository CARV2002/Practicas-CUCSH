<?php

use App\Http\Controllers\Auth\ActivarCuentaController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegistroAlumnoController;
use App\Http\Controllers\Auth\RegistroEmpresaController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    // Registro público: SOLO alumnos y empresas, siempre con rol y perfil.
    // El personal institucional (administrador) se crea desde el seeder o por el administrador.
    Route::view('register', 'pages.auth.registro')
        ->name('register');

    Route::get('registro/alumno', [RegistroAlumnoController::class, 'create'])
        ->name('registro.alumno');

    // throttle:registro (AppServiceProvider): tope por IP y por correo contra la creación masiva de cuentas
    Route::post('registro/alumno', [RegistroAlumnoController::class, 'store'])->middleware('throttle:registro');

    Route::get('registro/empresa', [RegistroEmpresaController::class, 'create'])
        ->name('registro.empresa');

    Route::post('registro/empresa', [RegistroEmpresaController::class, 'store'])->middleware('throttle:registro');

    Route::get('signin', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('signin', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');

    // Personal dado de alta por el administrador: configura su propia contraseña con el enlace de su correo
    Route::get('cuenta/activar/{token}', [ActivarCuentaController::class, 'create'])->name('cuenta.activar');
    Route::post('cuenta/activar', [ActivarCuentaController::class, 'store'])->middleware('throttle:10,1')->name('cuenta.activar.store');

    Route::get('auth/google', [GoogleAuthController::class, 'redirect'])->name('google.redirect');
    Route::get('auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');
    Route::get('registro/google', [GoogleAuthController::class, 'completar'])->name('registro.google');
    Route::post('registro/google', [GoogleAuthController::class, 'guardar'])->middleware('throttle:registro');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
