<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\PengajarController;
use App\Http\Controllers\Admin\PerusahaanJepangController;
use App\Http\Controllers\Admin\LowonganPerusahaanController;
use App\Http\Controllers\Admin\SeleksiPerusahaanController;
use App\Http\Controllers\Admin\LamaranSiswaController;
use App\Http\Controllers\Admin\InterviewPerusahaanController;
use App\Http\Controllers\Admin\HasilInterviewPerusahaanController;
use App\Http\Controllers\Admin\TagihanController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserRoleController;

// Tambahan Forgot + Reset Password
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;


/*
|--------------------------------------------------------------------------
| DEFAULT REDIRECT (Arahkan "/" ke login)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| AUTO REDIRECT SETELAH LOGIN BERDASARKAN ROLE
|--------------------------------------------------------------------------
*/
Route::get('/redirect-by-role', function () {
    $user = Auth::user();

    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->hasRole('staff')) {
        return redirect()->route('staff.dashboard');
    }

    if ($user->hasRole('siswa')) {
        return redirect()->route('siswa.dashboard');
    }

    return redirect()->route('dashboard');
})->middleware(['auth', 'verified'])->name('redirect.role');


/*
|--------------------------------------------------------------------------
| ROUTES FORGOT & RESET PASSWORD
|--------------------------------------------------------------------------
| Sesuai Laravel Breeze
|--------------------------------------------------------------------------
*/

// FORM REQUEST RESET PASSWORD (Forgot Password)
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
    ->middleware('guest')
    ->name('password.request');

// SUBMIT EMAIL RESET PASSWORD
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->middleware('guest')
    ->name('password.email');

// FORM RESET PASSWORD + TOKEN
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
    ->middleware('guest')
    ->name('password.reset');

// SUBMIT PASSWORD BARU
Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->middleware('guest')
    ->name('password.store');



/*
|--------------------------------------------------------------------------
| ROUTES WITH AUTH (SEMUA HARUS LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /**
     * ADMIN ONLY
     */
    Route::middleware(['role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            Route::resource('siswa', SiswaController::class);
            Route::resource('kelas', KelasController::class);
            Route::resource('pengajar', PengajarController::class);
            Route::resource('perusahaan-jepang', PerusahaanJepangController::class);

            Route::resource('lowongan-perusahaan', LowonganPerusahaanController::class);
            Route::resource('seleksi-perusahaan', SeleksiPerusahaanController::class);
            Route::resource('lamaran-siswa', LamaranSiswaController::class);
            Route::resource('interview-perusahaan', InterviewPerusahaanController::class);
            Route::resource('hasil-interview', HasilInterviewPerusahaanController::class);

            Route::resource('tagihan', TagihanController::class);
            Route::resource('pembayaran', PembayaranController::class);

            Route::resource('roles', RoleController::class);
            Route::resource('user-role', UserRoleController::class);
        });

    /**
     * STAFF ONLY
     */
    Route::middleware(['role:staff'])
        ->prefix('staff')
        ->name('staff.')
        ->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        });

    /**
     * SISWA ONLY
     */
    Route::middleware(['role:siswa'])
        ->prefix('siswa')
        ->name('siswa.')
        ->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        });

});


/*
|--------------------------------------------------------------------------
| AUTH ROUTES (BREEZE / FORTIFY)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
