<?php
 
use App\Http\Controllers\PackageController;
use Illuminate\Support\Facades\Route;
 
/*
|--------------------------------------------------------------------------
| MODUL CRUD 1 (Anggota 1) - Katalog Paket Publik & Manajemen Paket
|--------------------------------------------------------------------------
*/
Route::get('/paket', [PackageController::class, 'catalog'])->name('packages.catalog');
Route::get('/paket/{package}', [PackageController::class, 'show'])->name('packages.show');
 
Route::middleware(['auth', 'role:admin,management'])
    ->prefix('internal')
    ->name('internal.')
    ->group(function () {
        Route::resource('packages', PackageController::class)->except(['show']);
    });
