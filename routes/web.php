<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MitraBinaanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/', function () {
    // Redirect ke halaman list mitra setelah login
    return redirect()->route('mitra.index');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    // Route Profile Bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Rute yang bisa diakses SEMUA user yang login (read-only)
    Route::get('/mitra-binaan', [MitraBinaanController::class, 'index'])->name('mitra.index');

    // Grup rute yang HANYA bisa diakses oleh ADMIN
    Route::middleware('admin')->prefix('admin')->group(function () {
        // Menggunakan resource controller untuk CRUD, kecuali 'index' yang sudah umum
        Route::resource('mitra', MitraBinaanController::class)->except(['index']);

        // Rute spesifik untuk import excel
        Route::get('mitra-import', [MitraBinaanController::class, 'showImportForm'])->name('mitra.import.form');
        Route::post('mitra-import', [MitraBinaanController::class, 'import'])->name('mitra.import');

        // Rute spesifik untuk laporan PDF
        Route::get('mitra-report', [MitraBinaanController::class, 'generateReport'])->name('mitra.report');
    });
});

require __DIR__.'/auth.php';