<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FilmsController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ProfileController;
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
//        Route::get('/description/{film}', 'getMovieDescription');
        Route::get('/film', 'getFilm');
        Route::get('/statistics/me', 'getStatistics');
        Route::post('/statistics/save', 'saveStatistics');
        Route::post('/statistics/save/experience', 'saveExperience');
        Route::post('/statistics/save/level', 'saveLevel');
        Route::post('/statistics/save/streak', 'saveStreak');
        Route::post('/statistics/remove', 'removeStats');
    });

Route::prefix('/admin')
    ->controller(AdminController::class)
    ->group(function () {
        Route::post('/film', 'film');
        Route::post('/xlsx', 'xlsx');
    });

class ServiceFile
{
    public function sayHello() {
        var_dump('Hello World');
    }
}

Route::get('/check', function (ServiceFile $service) {
    $service->sayHello();
});











