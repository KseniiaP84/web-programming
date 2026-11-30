<?php

use App\Http\Controllers\PlaceController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')
    ->name('api.')
    ->group(function () {
        Route::apiResource('places', PlaceController::class);
    });
