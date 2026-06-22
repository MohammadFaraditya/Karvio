<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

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

});

require __DIR__ . '/auth.php';
