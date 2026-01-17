<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HealthProfileController;

Route::middleware('jwt.auth')->prefix('health_profile')->group(function () {
    Route::post('/', [HealthProfileController::class, 'store']);
    Route::get('/{user_id}', [HealthProfileController::class, 'show']);
    Route::put('/{id}', [HealthProfileController::class, 'update']);
    Route::delete('/{id}', [HealthProfileController::class, 'delete']);
});
