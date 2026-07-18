<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailOtpController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\NotificationPreferenceController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\PhoneLoginController;
use App\Http\Controllers\Auth\PhoneRegistrationController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    // Registration Selection
    Route::get('register/selection', [PhoneRegistrationController::class, 'showSelection'])
        ->name('register.selection');

    // Email Registration (Original)
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    // Email Registration OTP
    Route::get('register/email/verify', [EmailOtpController::class, 'showRegisterVerifyForm'])
        ->name('register.email.verify');

    Route::post('register/email/verify', [EmailOtpController::class, 'verifyRegisterOtp'])
        ->name('register.email.verify.submit');

    Route::post('register/email/resend', [EmailOtpController::class, 'resendRegisterOtp'])
        ->name('register.email.resend');

    // Phone Registration
    Route::get('register/phone', [PhoneRegistrationController::class, 'showPhoneForm'])
        ->name('register.phone');

    Route::post('register/phone/send', [PhoneRegistrationController::class, 'sendOtp'])
        ->name('register.phone.send');

    Route::get('register/phone/verify', [PhoneRegistrationController::class, 'showVerifyForm'])
        ->name('register.phone.verify');

    Route::post('register/phone/verify', [PhoneRegistrationController::class, 'verifyOtp'])
        ->name('register.phone.verify.submit');

    Route::post('register/phone/resend', [PhoneRegistrationController::class, 'resendOtp'])
        ->name('register.phone.resend');

    Route::get('register/phone/complete', [PhoneRegistrationController::class, 'showCompleteForm'])
        ->name('register.phone.complete');

    Route::post('register/phone/complete', [PhoneRegistrationController::class, 'complete'])
        ->name('register.phone.complete.submit');

    // Login Selection
    Route::get('login/selection', [PhoneLoginController::class, 'showSelection'])
        ->name('login.selection');

    // Email Login (Original)
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Email Login OTP
    Route::get('login/email/verify', [EmailOtpController::class, 'showLoginVerifyForm'])
        ->name('login.email.verify');

    Route::post('login/email/verify', [EmailOtpController::class, 'verifyLoginOtp'])
        ->name('login.email.verify.submit');

    Route::post('login/email/resend', [EmailOtpController::class, 'resendLoginOtp'])
        ->name('login.email.resend');

    // Phone Login
    Route::get('login/phone', [PhoneLoginController::class, 'showPhoneForm'])
        ->name('login.phone');

    Route::post('login/phone/send', [PhoneLoginController::class, 'sendOtp'])
        ->name('login.phone.send');

    Route::get('login/phone/verify', [PhoneLoginController::class, 'showVerifyForm'])
        ->name('login.phone.verify');

    Route::post('login/phone/verify', [PhoneLoginController::class, 'verifyOtp'])
        ->name('login.phone.verify.submit');

    Route::post('login/phone/resend', [PhoneLoginController::class, 'resendOtp'])
        ->name('login.phone.resend');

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

    // Notification Preferences (after registration)
    Route::get('notification-preferences', [NotificationPreferenceController::class, 'show'])
        ->name('notification.preferences');

    Route::post('notification-preferences', [NotificationPreferenceController::class, 'store'])
        ->name('notification.preferences.store');

    Route::post('notification-preferences/skip', [NotificationPreferenceController::class, 'skip'])
        ->name('notification.preferences.skip');
});
