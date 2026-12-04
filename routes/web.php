<?php

use App\Http\Controllers\HealthController;
use App\Http\Controllers\Lab7\PlaceWebController;
use App\Http\Controllers\PlaceController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/health', HealthController::class)->name('health');

Route::prefix('places')->name('places.')->group(function () {
    Route::get('/', [PlaceController::class, 'index'])
        ->name('index');

    Route::post('/', [PlaceController::class, 'store'])
        ->middleware('auth:sanctum')
        ->name('store');

    Route::get('/{id}', [PlaceController::class, 'show'])
        ->whereNumber('id')
        ->name('show');

    Route::put('/{id}', [PlaceController::class, 'update'])
        ->whereNumber('id')
        ->middleware('auth:sanctum')
        ->name('update');

    Route::delete('/{id}', [PlaceController::class, 'destroy'])
        ->whereNumber('id')
        ->middleware('auth:sanctum')
        ->name('destroy');
});

Route::prefix('lab-7')->name('lab7.')->group(function () {
    Route::resource('places', PlaceWebController::class);
});
