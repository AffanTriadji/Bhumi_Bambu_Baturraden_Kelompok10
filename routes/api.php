<?php
 
use App\Http\Controllers\Api\AuthApiController;
use Illuminate\Support\Facades\Route;
 
/*
|--------------------------------------------------------------------------
| RESTful API v1 - Wisata Bhumi Bambu Baturraden (Sanctum Bearer Token)
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->group(function () {
    if (class_exists(AuthApiController::class)) {
        Route::post('/auth/register', [AuthApiController::class, 'register']);
        Route::post('/auth/login', [AuthApiController::class, 'login']);
 
        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/auth/me', [AuthApiController::class, 'me']);
            Route::post('/auth/logout', [AuthApiController::class, 'logout']);
        });
    }
 
    foreach (['packages', 'reservations', 'payments', 'operations_finance'] as $module) {
        $path = __DIR__ . '/api/' . $module . '.php';
        if (file_exists($path)) {
            require $path;
        }
    }
});
