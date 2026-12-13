<?php
 
use App\Http\Controllers\Api\ReservationApiController;
use Illuminate\Support\Facades\Route;
 
Route::middleware(['auth:sanctum', 'role:visitor'])->group(function () {
    Route::get('/reservations', [ReservationApiController::class, 'index']);
    Route::get('/reservations/{reservation}', [ReservationApiController::class, 'show']);
});
