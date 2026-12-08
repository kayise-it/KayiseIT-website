<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\InitialPasswordController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\OidcController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\StaffAccountClaimController;
use App\Http\Controllers\Auth\StaffClaimController;
use App\Http\Controllers\Auth\TwoFactorChallengeController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::get('auth/oidc/frontchannel-logout', [OidcController::class, 'frontchannelLogout'])
    ->name('oidc.frontchannel');

Route::get('staffClaim', [StaffClaimController::class, 'create'])
    ->name('staff.claim');
Route::post('staffClaim', [StaffClaimController::class, 'store'])
    ->name('staff.claim.store');

Route::get('claim/{token}', [StaffAccountClaimController::class, 'create'])
    ->where('token', '[A-Za-z0-9]{48}')
    ->middleware('throttle:20,1')
    ->name('staff.account-claim');
Route::post('claim/{token}', [StaffAccountClaimController::class, 'store'])
    ->where('token', '[A-Za-z0-9]{48}')
    ->middleware('throttle:10,1')
    ->name('staff.account-claim.store');

Route::middleware('guest')->group(function () {
    Route::get('auth/oidc/redirect', [OidcController::class, 'redirect'])->name('oidc.redirect');
    Route::get('auth/oidc/callback', [OidcController::class, 'callback'])->name('oidc.callback');

    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');
        
    Route::get('registerapplicant', [RegisteredUserController::class, 'createapplicant'])
        ->name('registerapplicant');
        
    Route::get('registerintern', [RegisteredUserController::class, 'createintern'])
        ->name('registerintern');

    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::post('registerapplicant', [RegisteredUserController::class, 'storeapplicant']);
    Route::post('registerintern', [RegisteredUserController::class, 'storeintern']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');
    Route::get('loginapplicant', [AuthenticatedSessionController::class, 'createapplicant'])
        ->name('loginapplicant');
    Route::get('loginintern', [AuthenticatedSessionController::class, 'createintern'])
        ->name('loginintern');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::post('loginapplicant', [AuthenticatedSessionController::class, 'storeapplicant']);
    Route::post('loginintern', [AuthenticatedSessionController::class, 'storeintern']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', [EmailVerificationPromptController::class, '__invoke'])
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('create-password', [InitialPasswordController::class, 'create'])
        ->name('password.setup');

    Route::post('create-password', [InitialPasswordController::class, 'store'])
        ->name('password.setup.store');

    Route::get('two-factor', [TwoFactorChallengeController::class, 'create'])
        ->name('two-factor.challenge');

    Route::post('two-factor', [TwoFactorChallengeController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('two-factor.store');

    Route::post('two-factor/resend', [TwoFactorChallengeController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('two-factor.resend');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
