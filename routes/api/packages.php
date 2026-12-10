<?php
 
use App\Http\Controllers\Api\PackageApiController;
use Illuminate\Support\Facades\Route;
 
Route::get('/packages', [PackageApiController::class, 'index']);
Route::get('/packages/{package}', [PackageApiController::class, 'show']);
