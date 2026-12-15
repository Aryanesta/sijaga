<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\PortalPassword\Forgot\ShowPortalPasswordForgotController;
use App\Http\Controllers\Auth\PortalPassword\Forgot\ShowPortalPasswordForgotQuestionsController;
use App\Http\Controllers\Auth\PortalPassword\Forgot\ShowPortalPasswordForgotResetController;
use App\Http\Controllers\Auth\PortalPassword\Forgot\ShowPortalPasswordForgotSupportController;
use App\Http\Controllers\Auth\PortalPassword\Forgot\StorePortalPasswordForgotQuestionsController;
use App\Http\Controllers\Auth\PortalPassword\Forgot\StorePortalPasswordForgotResetController;
use App\Http\Controllers\Auth\PortalPassword\Forgot\StorePortalPasswordForgotTicketController;
use App\Http\Controllers\Auth\PortalPassword\Forgot\StorePortalPasswordForgotUsernameController;
use App\Http\Controllers\Auth\PortalPassword\ShowPortalPasswordSetupController;
use App\Http\Controllers\Auth\PortalPassword\ShowRequiredPortalPasswordResetController;
use App\Http\Controllers\Auth\PortalPassword\StorePortalPasswordSetupController;
use App\Http\Controllers\Auth\PortalPassword\StoreRequiredPortalPasswordResetController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::get('portal/password/forgot', ShowPortalPasswordForgotController::class)
    ->name('portal.password.forgot');
Route::post('portal/password/forgot', StorePortalPasswordForgotUsernameController::class)
    ->name('portal.password.forgot.username');
Route::get('portal/password/forgot/questions', ShowPortalPasswordForgotQuestionsController::class)
    ->name('portal.password.forgot.questions');
Route::post('portal/password/forgot/questions', StorePortalPasswordForgotQuestionsController::class)
    ->name('portal.password.forgot.questions.store');
Route::get('portal/password/forgot/reset', ShowPortalPasswordForgotResetController::class)
    ->name('portal.password.forgot.reset');
Route::post('portal/password/forgot/reset', StorePortalPasswordForgotResetController::class)
    ->name('portal.password.forgot.reset.store');
Route::get('portal/password/forgot/support', ShowPortalPasswordForgotSupportController::class)
    ->name('portal.password.forgot.support');
Route::post('portal/password/forgot/ticket', StorePortalPasswordForgotTicketController::class)
    ->name('portal.password.forgot.ticket');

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

    Route::get('account/password/setup', ShowPortalPasswordSetupController::class)
        ->name('account.password.setup');
    Route::post('account/password/setup', StorePortalPasswordSetupController::class)
        ->name('account.password.setup.store');
    Route::get('account/password/required', ShowRequiredPortalPasswordResetController::class)
        ->name('account.password.required');
    Route::post('account/password/required', StoreRequiredPortalPasswordResetController::class)
        ->name('account.password.required.store');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
