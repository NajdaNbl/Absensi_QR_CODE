<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\Admin\AbsensiController as AdminAbsensiController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExportPdfController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Anggota\AbsensiController as AnggotaAbsensiController;
use App\Http\Controllers\Anggota\DashboardController as AnggotaDashboardController;
use App\Http\Controllers\Anggota\KegiatanController as AnggotaKegiatanController;
use App\Http\Controllers\Anggota\PasswordController as AnggotaPasswordController;
use App\Http\Controllers\Anggota\ScanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    if (auth()->user()?->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('anggota.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('anggota', AnggotaController::class)->except(['show'])->parameters(['anggota' => 'anggota']);

        Route::resource('kegiatan', KegiatanController::class)->except(['show']);
        Route::get('/kegiatan/{kegiatan}/qrcode', [KegiatanController::class, 'qrcode'])->name('kegiatan.qrcode');
        Route::post('/kegiatan/{kegiatan}/restore', [KegiatanController::class, 'restore'])->name('kegiatan.restore')->withTrashed();

        Route::get('/absensi', [AdminAbsensiController::class, 'index'])->name('absensi.index');
        Route::get('/absensi/{kegiatan}', [AdminAbsensiController::class, 'show'])->name('absensi.show');
        Route::get('/absensi/{kegiatan}/pdf', [ExportPdfController::class, 'kegiatan'])->name('absensi.pdf');
        Route::get('/rekap/absensi', [AdminAbsensiController::class, 'rekap'])->name('absensi.rekap');
        Route::get('/rekap/absensi/pdf', [ExportPdfController::class, 'rekap'])->name('absensi.rekap.pdf');
        Route::post('/absensi/{absensi}/approve', [AdminAbsensiController::class, 'approve'])->name('absensi.approve');
        Route::post('/absensi/{absensi}/tolak', [AdminAbsensiController::class, 'tolak'])->name('absensi.tolak');
        Route::get('/absensi-manual/create', [AdminAbsensiController::class, 'createManual'])->name('absensi.create-manual');
        Route::post('/absensi-manual', [AdminAbsensiController::class, 'storeManual'])->name('absensi.store-manual');
    });

    Route::middleware('anggota')->prefix('anggota')->name('anggota.')->group(function () {
        Route::get('/dashboard', [AnggotaDashboardController::class, 'index'])->name('dashboard');

        Route::get('/kegiatan', [AnggotaKegiatanController::class, 'index'])->name('kegiatan.index');
        Route::post('/kegiatan/ajukan-izin', [AnggotaKegiatanController::class, 'ajukanIzin'])->name('kegiatan.ajukan-izin');

        Route::get('/absensi', [AnggotaAbsensiController::class, 'index'])->name('absensi.index');

        Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
        Route::post('/scan', [ScanController::class, 'store'])->name('scan.store')->middleware('throttle:10,1');

        Route::get('/password', [AnggotaPasswordController::class, 'edit'])->name('password.edit');
        Route::put('/password', [AnggotaPasswordController::class, 'update'])->name('password.update');
    });
});

Route::get('/absensi/{token}', [AbsensiController::class, 'scan'])->name('absensi.scan');

require __DIR__.'/auth.php';
