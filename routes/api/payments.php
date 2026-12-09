<?php
 
use App\Http\Controllers\Api\PaymentApiController;
use Illuminate\Support\Facades\Route;
 
Route::middleware(['auth:sanctum', 'role:admin,kasir'])->group(function () {
    Route::get('/payments', [PaymentApiController::class, 'index']);
    Route::get('/payments/{payment}', [PaymentApiController::class, 'show']);
});
