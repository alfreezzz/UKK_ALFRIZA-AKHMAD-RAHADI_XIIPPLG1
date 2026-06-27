<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::resource('jabatans', App\Http\Controllers\JabatanController::class);
    Route::resource('karyawans', App\Http\Controllers\KaryawanController::class);
    Route::resource('periodes', App\Http\Controllers\PeriodeController::class);

    // Custom gajis routes must come before resource definition
    Route::get('gajis/{gaji}/print', [App\Http\Controllers\GajiController::class, 'print'])->name('gajis.print');
    Route::get('gajis/export/csv', [App\Http\Controllers\GajiController::class, 'export'])->name('gajis.export');
    Route::resource('gajis', App\Http\Controllers\GajiController::class);
});

require __DIR__ . '/auth.php';
