<?php
 
use App\Http\Controllers\FrontDeskController;
use App\Http\Controllers\PaymentVerificationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WalkInController;
 
/*
|--------------------------------------------------------------------------
| MODUL CRUD 3 (Anggota 3) - Verifikasi Pembayaran (Admin) & Front Desk (Kasir)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', fn () => redirect()->route('admin.verifications.index'));
        Route::get('/verifikasi', [PaymentVerificationController::class, 'index'])->name('verifications.index');
        Route::post('/verifikasi/{reservation}/approve', [PaymentVerificationController::class, 'approve'])->name('verifications.approve');
        Route::post('/verifikasi/{reservation}/reject', [PaymentVerificationController::class, 'reject'])->name('verifications.reject');
        Route::delete('/verifikasi/{reservation}', [PaymentVerificationController::class, 'destroy'])->name('verifications.destroy');
    });
 
Route::middleware(['auth', 'role:kasir'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {
        Route::get('/', fn () => redirect()->route('kasir.frontdesk.index'));
        Route::get('/front-desk', [FrontDeskController::class, 'index'])->name('frontdesk.index');
        Route::post('/front-desk/{reservation}/pelunasan', [FrontDeskController::class, 'settle'])->name('frontdesk.settle');
        Route::post('/front-desk/{reservation}/check-in', [FrontDeskController::class, 'checkIn'])->name('frontdesk.checkin');
        Route::post('/front-desk/{reservation}/check-out', [FrontDeskController::class, 'checkOut'])->name('frontdesk.checkout');
    });
 
// Pesanan Outbound & Gathering (diakses oleh Admin & Kasir)
Route::middleware(['auth', 'role:admin,kasir'])
    ->prefix('internal')
    ->name('internal.')
    ->group(function () {
        Route::get('/outbound', [FrontDeskController::class, 'outbound'])->name('outbound.index');
    });

    Route::middleware(['auth', 'role:kasir'])
    ->prefix('kasir/walk-in')
    ->name('kasir.walkin.')
    ->group(function () {
        Route::get('/', [WalkInController::class, 'index'])->name('index');
        Route::post('/', [WalkInController::class, 'store'])->name('store');
        Route::get('/{walkin}/struk', [WalkInController::class, 'receipt'])->name('receipt');
        Route::delete('/{walkin}', [WalkInController::class, 'destroy'])->name('destroy');
    });
