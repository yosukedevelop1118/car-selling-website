<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::get('/car/search', [CarController::class, 'search'])
    ->name('car.search');

Route::middleware('auth')->group(function () {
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

    Route::get('/profile', [ProfileController::class, 'edit'])
    ->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    Route::post('/car/{car}/watchlist', [CarController::class, 'toggleWatchlist'])
        ->name('car.watchlist.toggle');

});

Route::middleware('guest')->group(function () {
    Route::get('/signup', [SignupController::class, 'create'])->name('signup');
    Route::post('/signup', [SignupController::class, 'store'])->name('signup.store');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::get('/car/{car}/phone', [CarController::class, 'phone'])
    ->name('car.phone');
Route::get('/car/{car}', [CarController::class, 'show'])
    ->name('car.show');