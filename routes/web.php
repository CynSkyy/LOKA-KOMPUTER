<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\GajiController;
use App\Http\Controllers\BonusController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\DashboardController;

// Halaman awal otomatis arahkan sesuai status login & role
Route::get('/', function () {
    /** @var \App\Models\User|null $user */
    $user = Auth::user();

    if (! $user) {
        return redirect()->route('login');
    }

    return match ($user->role) {
        'admin'    => redirect()->route('admin.dashboard'),
        'owner'    => redirect()->route('owner.dashboard'),
        'karyawan' => redirect()->route('portal.dashboard'),
        default    => redirect()->route('login'),
    };
});

// Login & Logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ================= ADMIN =================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'admin'])->name('admin.dashboard');

    // Karyawan
    Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
    Route::get('/karyawan/create', [KaryawanController::class, 'create'])->name('karyawan.create');
    Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');
    Route::get('/karyawan/{karyawan}/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
    Route::put('/karyawan/{karyawan}', [KaryawanController::class, 'update'])->name('karyawan.update');
    Route::delete('/karyawan/{karyawan}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');

    // Absensi (urutan /rekap wajib di atas /{karyawan}/edit)
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/absensi/rekap', [AbsensiController::class, 'rekap'])->name('absensi.rekap');
    Route::get('/absensi/{karyawan}/edit', [AbsensiController::class, 'edit'])->name('absensi.edit');
    Route::put('/absensi/{karyawan}', [AbsensiController::class, 'update'])->name('absensi.update');
});

// ================= OWNER =================
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/owner', [DashboardController::class, 'owner'])->name('owner.dashboard');

    Route::get('/owner/gaji', [GajiController::class, 'index'])->name('owner.gaji');
    Route::get('/owner/gaji/{karyawan}/edit', [GajiController::class, 'edit'])->name('owner.gaji.edit');
    Route::put('/owner/gaji/{karyawan}', [GajiController::class, 'update'])->name('owner.gaji.update');

    Route::get('/owner/rekap-gaji', [GajiController::class, 'rekap'])->name('owner.rekap-gaji');
    Route::get('/owner/rekap-gaji/{periode}/unduh', [GajiController::class, 'unduhRekap'])->name('owner.rekap-gaji.unduh');

    Route::get('/owner/bonus', [BonusController::class, 'index'])->name('owner.bonus.index');
    Route::get('/owner/bonus/create', [BonusController::class, 'create'])->name('owner.bonus.create');
    Route::post('/owner/bonus/hasil', [BonusController::class, 'hasil'])->name('owner.bonus.hasil');
    Route::post('/owner/bonus', [BonusController::class, 'store'])->name('owner.bonus.store');
    Route::get('/owner/bonus/{periode}', [BonusController::class, 'detail'])
        ->where('periode', '\d{4}-(0[1-9]|1[0-2])')
        ->name('owner.bonus.detail');
});

// ================= KARYAWAN =================
Route::middleware(['auth', 'role:karyawan'])->group(function () {
    Route::get('/portal', [PortalController::class, 'dashboard'])->name('portal.dashboard');
    Route::get('/portal/gaji', [PortalController::class, 'gaji'])->name('portal.gaji');
    Route::get('/portal/riwayat-gaji', [PortalController::class, 'riwayatGaji'])->name('portal.riwayat-gaji');
    Route::post('/portal/absensi', [PortalController::class, 'absen'])->name('portal.absensi');
    Route::post('/portal/absensi/pulang', [PortalController::class, 'absenPulang'])->name('portal.absensi.pulang');
});