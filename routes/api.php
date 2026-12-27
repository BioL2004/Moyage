<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SavedMarkerController;
use App\Http\Controllers\MarkerController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);

    Route::get('/media/marker/{userId}/{filename}', [MediaController::class, 'marker'])
        ->name('media.marker')
        ->where('filename', '.*');

    // Gemerkte Events
    Route::get('/markers/saved', [SavedMarkerController::class, 'index']);
    Route::post('/markers/{marker}/save', [SavedMarkerController::class, 'toggle']);
});

/*
|--------------------------------------------------------------------------
| Marker (öffentlich erreichbar, erkennt eingeloggte User optional)
|--------------------------------------------------------------------------
*/
Route::get('/markers/data', [MarkerController::class, 'data'])
    ->middleware('optional.sanctum')
    ->name('markers.data');
