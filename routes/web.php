<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminHargaBbmController;
use App\Http\Controllers\Admin\AdminKendaraanController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route root: redirect ke dashboard jika sudah login, atau ke halaman login
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::prefix('admin')
    ->middleware(['auth', 'superadmin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/toggle-ban', [AdminUserController::class, 'toggleBan'])->name('users.toggle-ban');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('/kendaraan', [AdminKendaraanController::class, 'index'])->name('kendaraan.index');
        Route::get('/kendaraan/{kendaraan}', [AdminKendaraanController::class, 'show'])->name('kendaraan.show');
        Route::delete('/kendaraan/{kendaraan}', [AdminKendaraanController::class, 'destroy'])->name('kendaraan.destroy');

        Route::get('/harga-bbm', [AdminHargaBbmController::class, 'index'])->name('harga-bbm.index');
        Route::post('/harga-bbm', [AdminHargaBbmController::class, 'store'])->name('harga-bbm.store');
        Route::delete('/harga-bbm/{hargaBbm}', [AdminHargaBbmController::class, 'destroy'])->name('harga-bbm.destroy');
    });

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Kendaraan
    Route::resource('kendaraan', \App\Http\Controllers\KendaraanController::class);
    Route::patch('kendaraan/{kendaraan}/odometer', [\App\Http\Controllers\KendaraanController::class, 'updateOdometer'])
        ->name('kendaraan.odometer');

    // Kelola Anggota Kendaraan
    Route::get('kendaraan/{kendaraan}/anggota', [\App\Http\Controllers\AksesKendaraanController::class, 'index'])
        ->name('kendaraan.anggota.index');
    Route::post('kendaraan/{kendaraan}/anggota', [\App\Http\Controllers\AksesKendaraanController::class, 'store'])
        ->name('kendaraan.anggota.store');
    Route::patch('kendaraan/{kendaraan}/anggota/{akses}', [\App\Http\Controllers\AksesKendaraanController::class, 'update'])
        ->name('kendaraan.anggota.update');
    Route::delete('kendaraan/{kendaraan}/anggota/{akses}', [\App\Http\Controllers\AksesKendaraanController::class, 'destroy'])
        ->name('kendaraan.anggota.destroy');

    // Modul Servis & Maintenance
    Route::get('kendaraan/{kendaraan}/servis', [\App\Http\Controllers\ServisController::class, 'index'])
        ->name('kendaraan.servis.index');
    Route::get('kendaraan/{kendaraan}/servis/create', [\App\Http\Controllers\ServisController::class, 'create'])
        ->name('kendaraan.servis.create');
    Route::post('kendaraan/{kendaraan}/servis', [\App\Http\Controllers\ServisController::class, 'store'])
        ->name('kendaraan.servis.store');
    Route::get('kendaraan/{kendaraan}/servis/{servis}/edit', [\App\Http\Controllers\ServisController::class, 'edit'])
        ->name('kendaraan.servis.edit');
    Route::put('kendaraan/{kendaraan}/servis/{servis}', [\App\Http\Controllers\ServisController::class, 'update'])
        ->name('kendaraan.servis.update');
    Route::delete('kendaraan/{kendaraan}/servis/{servis}', [\App\Http\Controllers\ServisController::class, 'destroy'])
        ->name('kendaraan.servis.destroy');

    // Jadwal Servis Komponen
    Route::post('kendaraan/{kendaraan}/jadwal-servis', [\App\Http\Controllers\JadwalServisController::class, 'store'])
        ->name('kendaraan.jadwal-servis.store');
    Route::delete('kendaraan/{kendaraan}/jadwal-servis/{jadwal}', [\App\Http\Controllers\JadwalServisController::class, 'destroy'])
        ->name('kendaraan.jadwal-servis.destroy');

    // Modul Bahan Bakar (BBM)
    Route::get('kendaraan/{kendaraan}/bbm', [\App\Http\Controllers\BbmController::class, 'index'])
        ->name('kendaraan.bbm.index');
    Route::get('kendaraan/{kendaraan}/bbm/create', [\App\Http\Controllers\BbmController::class, 'create'])
        ->name('kendaraan.bbm.create');
    Route::post('kendaraan/{kendaraan}/bbm', [\App\Http\Controllers\BbmController::class, 'store'])
        ->name('kendaraan.bbm.store');
    Route::get('kendaraan/{kendaraan}/bbm/{bbm}/edit', [\App\Http\Controllers\BbmController::class, 'edit'])
        ->name('kendaraan.bbm.edit');
    Route::put('kendaraan/{kendaraan}/bbm/{bbm}', [\App\Http\Controllers\BbmController::class, 'update'])
        ->name('kendaraan.bbm.update');
    Route::delete('kendaraan/{kendaraan}/bbm/{bbm}', [\App\Http\Controllers\BbmController::class, 'destroy'])
        ->name('kendaraan.bbm.destroy');

    // Modul Pajak Kendaraan
    Route::get('kendaraan/{kendaraan}/pajak', [\App\Http\Controllers\PajakController::class, 'index'])
        ->name('kendaraan.pajak.index');
    Route::get('kendaraan/{kendaraan}/pajak/create', [\App\Http\Controllers\PajakController::class, 'create'])
        ->name('kendaraan.pajak.create');
    Route::post('kendaraan/{kendaraan}/pajak', [\App\Http\Controllers\PajakController::class, 'store'])
        ->name('kendaraan.pajak.store');
    Route::get('kendaraan/{kendaraan}/pajak/{pajak}/edit', [\App\Http\Controllers\PajakController::class, 'edit'])
        ->name('kendaraan.pajak.edit');
    Route::put('kendaraan/{kendaraan}/pajak/{pajak}', [\App\Http\Controllers\PajakController::class, 'update'])
        ->name('kendaraan.pajak.update');
    Route::delete('kendaraan/{kendaraan}/pajak/{pajak}', [\App\Http\Controllers\PajakController::class, 'destroy'])
        ->name('kendaraan.pajak.destroy');

    // Modul Jurnal Kondisi Kendaraan
    Route::get('kendaraan/{kendaraan}/jurnal', [\App\Http\Controllers\JurnalKendaraanController::class, 'index'])
        ->name('kendaraan.jurnal.index');
    Route::get('kendaraan/{kendaraan}/jurnal/create', [\App\Http\Controllers\JurnalKendaraanController::class, 'create'])
        ->name('kendaraan.jurnal.create');
    Route::post('kendaraan/{kendaraan}/jurnal', [\App\Http\Controllers\JurnalKendaraanController::class, 'store'])
        ->name('kendaraan.jurnal.store');
    Route::get('kendaraan/{kendaraan}/jurnal/{jurnal}/edit', [\App\Http\Controllers\JurnalKendaraanController::class, 'edit'])
        ->name('kendaraan.jurnal.edit');
    Route::put('kendaraan/{kendaraan}/jurnal/{jurnal}', [\App\Http\Controllers\JurnalKendaraanController::class, 'update'])
        ->name('kendaraan.jurnal.update');
    Route::delete('kendaraan/{kendaraan}/jurnal/{jurnal}', [\App\Http\Controllers\JurnalKendaraanController::class, 'destroy'])
        ->name('kendaraan.jurnal.destroy');

    // Pusat Notifikasi In-App
    Route::get('notifications', [\App\Http\Controllers\NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::patch('notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])
        ->name('notifications.markAsRead');
    Route::post('notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])
        ->name('notifications.markAllAsRead');

    // Ekspor PDF & Excel (Servis & BBM)
    Route::get('kendaraan/{kendaraan}/servis/export/pdf', [\App\Http\Controllers\ExportController::class, 'exportServisPdf'])
        ->name('export.servis.pdf');
    Route::get('kendaraan/{kendaraan}/servis/export/excel', [\App\Http\Controllers\ExportController::class, 'exportServisExcel'])
        ->name('export.servis.excel');
    Route::get('kendaraan/{kendaraan}/bbm/export/pdf', [\App\Http\Controllers\ExportController::class, 'exportBbmPdf'])
        ->name('export.bbm.pdf');
    Route::get('kendaraan/{kendaraan}/bbm/export/excel', [\App\Http\Controllers\ExportController::class, 'exportBbmExcel'])
        ->name('export.bbm.excel');

    // Audit Log Aktivitas Kendaraan
    Route::get('kendaraan/{kendaraan}/log-aktivitas', [\App\Http\Controllers\LogAktivitasController::class, 'index'])
        ->name('kendaraan.log-aktivitas.index');

});

require __DIR__ . '/auth.php';
