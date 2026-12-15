<?php

use App\Http\Controllers\Api\FinancialApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/financial/summary', [FinancialApiController::class, 'summary'])
        ->middleware('role:management');
});
