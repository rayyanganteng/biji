<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\MataPelajaranController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('register');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/raport/{siswa}/pdf', [NilaiController::class, 'exportPdfRaport'])->name('nilai.export.pdf');

    Route::resource('nilai', NilaiController::class);
    Route::get('/raport/{siswa}', [NilaiController::class, 'raport'])->name('nilai.raport');
// routes/web.php
Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::resource('siswa', SiswaController::class);
    Route::resource('mata_pelajaran', MataPelajaranController::class);
    Route::get('/my-raport', [NilaiController::class, 'myRaport'])->name('my.raport');
});

require __DIR__.'/auth.php';
