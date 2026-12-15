<?php
 
use App\Http\Controllers\PackageController;
use Illuminate\Support\Facades\Route;
 
// Route Katalog Publik & Manajemen Paket Wisata
Route::get('/paket', [PackageController::class, 'catalog'])->name('packages.catalog');
Route::get('/paket/{package}', [PackageController::class, 'show'])->name('packages.show');
 
Route::middleware(['auth', 'role:admin,management'])
    ->prefix('internal')
    ->name('internal.')
    ->group(function () {
        Route::resource('packages', PackageController::class)->except(['show']);
    });
