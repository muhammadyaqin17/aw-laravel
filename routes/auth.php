<?php

use App\Actions\Auth\ConfirmPasswordAction;
use App\Actions\Auth\LoginUserAction;
use App\Actions\Auth\LogoutUserAction;
use App\Actions\Auth\RegisterUserAction;
use App\Actions\Auth\ResetPasswordAction;
use App\Actions\Auth\SendEmailVerificationNotificationAction;
use App\Actions\Auth\SendPasswordResetLinkAction;
use App\Actions\Auth\ShowConfirmPasswordAction;
use App\Actions\Auth\ShowEmailVerificationPromptAction;
use App\Actions\Auth\ShowForgotPasswordAction;
use App\Actions\Auth\ShowLoginAction;
use App\Actions\Auth\ShowRegisterAction;
use App\Actions\Auth\ShowResetPasswordAction;
use App\Actions\Auth\UpdatePasswordAction;
use App\Actions\Auth\VerifyEmailAction;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {

    // Register
    Route::get('register', ShowRegisterAction::class)
                ->name('register');

    Route::post('register', RegisterUserAction::class);

    // Login
    Route::get('login', ShowLoginAction::class)
                ->name('login');

    Route::post('login', LoginUserAction::class);

    // Forgot Password
    Route::get('forgot-password', ShowForgotPasswordAction::class)
                ->name('password.request');

    Route::post('forgot-password', SendPasswordResetLinkAction::class)
                ->name('password.email');

    // Reset Password
    Route::get('reset-password/{token}', ShowResetPasswordAction::class)
                ->name('password.reset');

    Route::post('reset-password', ResetPasswordAction::class)
                ->name('password.store');
});

Route::middleware('auth')->group(function () {

    // Verify Email (Prompt & Send Notification)
    Route::get('verify-email', ShowEmailVerificationPromptAction::class)
                ->name('verification.notice');

    Route::post('email/verification-notification', SendEmailVerificationNotificationAction::class)
                ->middleware('throttle:6,1')
                ->name('verification.send');

    // Verify Email (Click Link)
    Route::get('verify-email/{id}/{hash}', VerifyEmailAction::class)
                ->middleware(['signed', 'throttle:6,1'])
                ->name('verification.verify');

    // Confirm Password
    Route::get('confirm-password', ShowConfirmPasswordAction::class)
                ->name('password.confirm');

    Route::post('confirm-password', ConfirmPasswordAction::class);

    // Update Password (Profile)
    Route::put('password', UpdatePasswordAction::class)
                ->name('password.update');

    // Logout
    Route::post('logout', LogoutUserAction::class)
                ->name('logout');
});
