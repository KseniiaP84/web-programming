<?php

use App\Http\Controllers\HealthController;
use App\Http\Controllers\Lab7\PlaceWebController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\WebAuthController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/health', HealthController::class)->name('health');

// Маршрути автентифікації для гостей
Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [WebAuthController::class, 'login']);

    Route::get('/register', [WebAuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [WebAuthController::class, 'register']);
});

// Вихід із системи
Route::post('/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('places')->name('places.')->group(function () {
    Route::get('/', [PlaceController::class, 'index'])
        ->name('index');

    Route::post('/', [PlaceController::class, 'store'])
        ->middleware('auth:sanctum')
        ->name('store');

    Route::get('/{place}', [PlaceController::class, 'show'])
        ->whereNumber('place')
        ->name('show');

    Route::put('/{place}', [PlaceController::class, 'update'])
        ->whereNumber('place')
        ->middleware('auth:sanctum')
        ->name('update');

    Route::delete('/{place}', [PlaceController::class, 'destroy'])
        ->whereNumber('place')
        ->middleware('auth:sanctum')
        ->name('destroy');
});

// Публічні маршрути перегляду
Route::prefix('lab-7')->name('lab7.')->group(function () {
    Route::get('/places', [PlaceWebController::class, 'index'])
        ->name('places.index');

    Route::get('/places/{place}', [PlaceWebController::class, 'show'])
        ->whereNumber('place')
        ->name('places.show');
});

// Захищені маршрути керування закладами
Route::middleware('auth')->prefix('lab-7')->name('lab7.')->group(function () {
    Route::resource('places', PlaceWebController::class)
        ->except(['index', 'show']);
});
