<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SignupController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [HomeController::class, 'index']);

Route::get('/car/search', [CarController::class, 'search'])->name('car.search');

Route::middleware('auth')->group(function () {
    Route::get('/car/watchlist', [CarController::class, 'watchlist'])
        ->name('car.watchlist');

    Route::resource('car', CarController::class)->except(['show']);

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

    // 画像管理とログアウトはそのまま
    });


    Route::get('/car/{car}/images', [CarController::class, 'images'])
        ->name('car.images');
    Route::post('/car/{car}/images', [CarController::class, 'storeImages'])
        ->name('car.images.store');
    Route::put('/car/{car}/images/positions', [CarController::class, 'updateImagePositions'])
        ->name('car.images.positions');
    Route::delete('/car/{car}/images/{image}', [CarController::class, 'destroyImage'])
        ->name('car.images.destroy');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

Route::middleware('guest')->group(function () {
    Route::get('/signup', [SignupController::class, 'create'])->name('signup');
    Route::post('/signup', [SignupController::class, 'store'])->name('signup.store');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::get('/car/{car}', [CarController::class, 'show'])->name('car.show');