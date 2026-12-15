<?php

use App\Http\Controllers\TentController;
use App\Http\Controllers\FinancialReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
|MODUL CRUD 2 (Anggota 2) - Operasional Tenda & Laporan Finansial
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Manajemen Tenda
    Route::prefix('operasional/tents')
        ->name('operasional.tents.')
        ->middleware('role:operasional')
        ->group(function () {

            Route::get('/', [TentController::class, 'index'])
                ->name('index');

            Route::get('/create', [TentController::class, 'create'])
                ->name('create');

            Route::post('/', [TentController::class, 'store'])
                ->name('store');

            Route::get('/{tent}/edit', [TentController::class, 'edit'])
                ->name('edit');

            Route::put('/{tent}', [TentController::class, 'update'])
                ->name('update');

            Route::patch('/{tent}/status', [TentController::class, 'updateStatus'])
                ->name('status');

            Route::delete('/{tent}', [TentController::class, 'destroy'])
                ->name('destroy');
        });

    // Laporan Finansial
    Route::prefix('management/financial')
        ->name('management.financial.')
        ->middleware('role:admin')
        ->group(function () {

            Route::get('/', [FinancialReportController::class, 'index'])
                ->name('index');

            Route::get('/export', [FinancialReportController::class, 'export'])
                ->name('export');
        });
});
