<?php
 
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
 
/*
|--------------------------------------------------------------------------
| Portal Publik & Autentikasi Multi-Role
|--------------------------------------------------------------------------
*/
if (class_exists(HomeController::class)) {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/spot-alami', [HomeController::class, 'spots'])->name('spots');
    Route::get('/cerita-kami', [HomeController::class, 'story'])->name('story');
    Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');
}
 
if (class_exists(AuthController::class)) {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.store');
        Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    });
 
    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');
 
    Route::get('/dashboard', function (Request $request) {
    /** @var \App\Models\User|null $user */
    $user = $request->user();

    if (!$user) {
        return redirect()->route('home');
    }

    $target = $user->dashboardRouteName();

    return Route::has($target)
        ? redirect()->route($target)
        : redirect()->route('home');
})->middleware('auth')->name('dashboard');
}
 
/*
|--------------------------------------------------------------------------
| Loader Otomatis Route Per Modul (Kolaborasi Tim 4 Orang)
|--------------------------------------------------------------------------
*/
foreach (['packages', 'reservations', 'verifications_frontdesk', 'operations_finance'] as $module) {
    $path = __DIR__ . '/web/' . $module . '.php';
    if (file_exists($path)) {
        require $path;
    }
}
