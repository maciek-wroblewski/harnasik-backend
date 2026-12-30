<?php

use App\Http\Controllers\Api\IssueSimilarityController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('/health', [HealthController::class, 'show']);

Route::prefix('v1')->group(function () {
    Route::post('/issues/check-similar', IssueSimilarityController::class);
});