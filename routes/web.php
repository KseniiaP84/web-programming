<?php

use App\Http\Controllers\PlaceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/health', function () {
    return response()->json([
        'status' => 'OK',
        'timestamp' => now(),
    ]);
})->name('health');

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
