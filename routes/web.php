<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmailVerificationNotificationController;
use App\Http\Controllers\EmailVerificationPromptController;
use App\Http\Controllers\NewPasswordController;
use App\Http\Controllers\PasswordResetLinkController;
use App\Http\Controllers\VerifyEmailController;
use App\Http\Controllers\SocialLoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::get('/car/search', [CarController::class, 'search'])
    ->name('car.search');

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('/email/verification-notification', EmailVerificationNotificationController::class)
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    Route::middleware('verified')->group(function () {
        Route::get('/car/watchlist', [CarController::class, 'watchlist'])
            ->name('car.watchlist');

        Route::middleware('phone.required')->group(function () {
            Route::get('/car/create', [CarController::class, 'create'])
                ->name('car.create');
            Route::post('/car', [CarController::class, 'store'])
                ->name('car.store');
        });

        Route::resource('car', CarController::class)
            ->except(['show', 'create', 'store']);

        Route::get('/car/{car}/images', [CarController::class, 'images'])
            ->name('car.images');
        Route::post('/car/{car}/images', [CarController::class, 'storeImages'])
            ->name('car.images.store');
        Route::put('/car/{car}/images/positions', [CarController::class, 'updateImagePositions'])
            ->name('car.images.positions');
        Route::delete('/car/{car}/images/{image}', [CarController::class, 'destroyImage'])
            ->name('car.images.destroy');

        Route::post('/car/{car}/watchlist', [CarController::class, 'toggleWatchlist'])
            ->name('car.watchlist.toggle');
    });
});



Route::middleware('guest')->group(function () {
    Route::get('/signup', [SignupController::class, 'create'])->name('signup');
    Route::post('/signup', [SignupController::class, 'store'])->name('signup.store');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
    ->name('password.request');

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->name('password.update');

    Route::get('/auth/{provider}/redirect', [SocialLoginController::class, 'redirect'])
    ->whereIn('provider', ['google', 'github'])
    ->name('social.redirect');

    Route::get('/auth/{provider}/callback', [SocialLoginController::class, 'callback'])
        ->whereIn('provider', ['google', 'github'])
        ->name('social.callback');
});

Route::get('/car/{car}/phone', [CarController::class, 'phone'])
    ->name('car.phone');
Route::get('/car/{car}', [CarController::class, 'show'])
    ->name('car.show');