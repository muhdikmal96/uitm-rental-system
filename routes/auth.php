<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('auth/google/redirect', [App\Http\Controllers\Auth\GoogleAuthController::class, 'redirect'])
        ->name('auth.google.redirect');
    Route::get('auth/google', [App\Http\Controllers\Auth\GoogleAuthController::class, 'redirect'])
        ->name('auth.google');
    Route::get('auth/google/callback', [App\Http\Controllers\Auth\GoogleAuthController::class, 'callback'])
        ->name('auth.google.callback');

    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:5,1');

    // 6-Digit Email Verification OTP for Landlords
    Route::get('verify-otp', [RegisteredUserController::class, 'showOtpForm'])
        ->name('otp.verify.form');
    Route::post('verify-otp', [RegisteredUserController::class, 'verifyOtp'])
        ->middleware('throttle:5,1')
        ->name('otp.verify');
    Route::post('resend-otp', [RegisteredUserController::class, 'resendOtp'])
        ->middleware('throttle:3,5')
        ->name('otp.resend');
    Route::get('change-verification-email', [RegisteredUserController::class, 'showChangeEmailForm'])
        ->name('otp.change_email.form');
    Route::post('change-verification-email', [RegisteredUserController::class, 'updateVerificationEmail'])
        ->middleware('throttle:3,5')
        ->name('otp.change_email.save');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    // Landlord Google OAuth Profile Completion (IC Name & Phone)
    Route::get('landlord/complete-profile', [App\Http\Controllers\Auth\GoogleAuthController::class, 'showOnboardingForm'])
        ->name('landlord.onboarding');
    Route::post('landlord/complete-profile', [App\Http\Controllers\Auth\GoogleAuthController::class, 'saveOnboarding'])
        ->name('landlord.onboarding.save');

    // Student Gender Selection Onboarding (When Gender Cannot Be Auto-Detected from Name)
    Route::get('student/gender-selection', [App\Http\Controllers\Auth\StudentOnboardingController::class, 'show'])
        ->name('student.gender.select');
    Route::post('student/gender-selection', [App\Http\Controllers\Auth\StudentOnboardingController::class, 'save'])
        ->name('student.gender.save');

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

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store'])
        ->middleware('throttle:6,1');

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
