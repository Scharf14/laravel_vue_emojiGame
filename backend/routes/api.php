<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GuessController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StatsController;
use App\Http\Middleware\EnsureTokenValid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware(EnsureTokenValid::class);

Route::prefix('/auth')
    ->controller(AuthController::class)
    ->group(function () {
        Route::post('/login', 'login');
        Route::post('/register', 'register');
        Route::post('/logout', 'logout')->middleware(EnsureTokenValid::class);
    });

Route::prefix('/profile')
    ->controller(ProfileController::class)
    ->middleware(EnsureTokenValid::class)
    ->group(function () {
        Route::post('/avatar/upload', 'uploadAvatar');
        Route::post('/avatar/store', 'storeAvatar');
        Route::get('/avatar/show', 'getAvatar');
    });

Route::prefix('/game')
    ->controller(GameController::class)
    ->middleware(EnsureTokenValid::class)
    ->group(function () {
        Route::get('/data', 'getGameData');
        Route::get('/frame/{film}', 'getFrame');
        Route::get('/film', 'getFilm');
    });

Route::prefix('/stats')
    ->controller(StatsController::class)
    ->middleware(EnsureTokenValid::class)
    ->group(function () {
        Route::get('/me', 'getStatistics');
        Route::post('/reset', 'resetStats');
        Route::post('/save/exp', 'saveExp');
        Route::post('/save/streak', 'saveStreak');
        Route::post('/save/level', 'saveLevel');
    });

Route::prefix('/admin')
    ->controller(AdminController::class)
    ->middleware(EnsureTokenValid::class)
    ->group(function () {
        Route::post('/film', 'film');
        Route::post('/excel', 'excel');
        Route::get('/users', )
    });


Route::prefix('/metric')
    ->controller(GuessController::class)
    ->middleware(EnsureTokenValid::class)
    ->group(function () {
       Route::post('/store', 'storeGuess');
    });








