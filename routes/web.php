<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SignupController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [HomeController::class, 'index'] );

Route::get('/car/search', [CarController::class, 'search'] )->name('car.search');
Route::get('/car/watchlist', [CarController::class, 'watchlist'] )->name('car.watchlist');
Route::resource('car', CarController::class);

Route::get('/signup', [SignupController::class, 'create'] )->name('signup');

Route::get('/login', [LoginController::class, 'create'] )->name('login');

Route::get('/car/{car}/images', [CarController::class, 'images'])
    ->name('car.images');
Route::post('/car/{car}/images', [CarController::class, 'storeImages'])
    ->name('car.images.store');
Route::put('/car/{car}/images/positions', [CarController::class, 'updateImagePositions'])
    ->name('car.images.positions');
Route::delete('/car/{car}/images/{image}', [CarController::class, 'destroyImage'])
    ->name('car.images.destroy');