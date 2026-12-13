<?php
 
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;
 
/*
|--------------------------------------------------------------------------
| MODUL CRUD 2 (Anggota 2) - Reservasi Online, Cek Status & E-Tiket Pengunjung
|--------------------------------------------------------------------------
*/
Route::get('/cek-reservasi', [ReservationController::class, 'checkStatus'])->name('reservations.check');
 
Route::middleware(['auth', 'role:visitor'])
    ->prefix('akun')
    ->name('visitor.')
    ->group(function () {
        Route::get('/', fn () => redirect()->route('visitor.reservations.index'));
        Route::get('/reservasi', [ReservationController::class, 'index'])->name('reservations.index');
        Route::get('/reservasi/buat', [ReservationController::class, 'create'])->name('reservations.create');
        Route::post('/reservasi', [ReservationController::class, 'store'])->name('reservations.store');
        Route::get('/reservasi/{reservation}', [ReservationController::class, 'show'])->name('reservations.show');
        Route::get('/reservasi/{reservation}/eticket', [ReservationController::class, 'eticket'])->name('reservations.eticket');
        Route::get('/reservasi/{reservation}/ajukan-ulang', [ReservationController::class, 'edit'])->name('reservations.edit');
        Route::put('/reservasi/{reservation}', [ReservationController::class, 'update'])->name('reservations.update');
        Route::delete('/reservasi/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
    });
