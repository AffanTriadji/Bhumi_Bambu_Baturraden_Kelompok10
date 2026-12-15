<?php

use App\Http\Controllers\Api\TentApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/tents', [TentApiController::class, 'index'])
        ->middleware('role:operasional,kasir');

    Route::patch('/tents/{tent}/status', [TentApiController::class, 'updateStatus'])
        ->middleware('role:operasional');
});