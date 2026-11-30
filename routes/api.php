<?php

use App\Http\Controllers\Api\ProjectSummaryApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::get('/projects/{project}/summary', [ProjectSummaryApiController::class, 'show'])
        ->middleware('auth')
        ->name('api.projects.summary');
});
