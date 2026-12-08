<?php

use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\StatistikController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/pegawai');

// Daftar pegawai boleh dilihat tanpa login (asumsi A4).
Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
Route::get('/pegawai/data', [PegawaiController::class, 'data'])->name('pegawai.data');

// Grafik statistik juga publik (asumsi A4).
Route::get('/statistik', [StatistikController::class, 'index'])->name('statistik.index');
Route::get('/statistik/gender', [StatistikController::class, 'gender'])->name('statistik.gender');
Route::get('/statistik/departemen', [StatistikController::class, 'departemen'])->name('statistik.departemen');

// Membuka form edit dan semua aksi tulis wajib login; request AJAX tanpa login dibalas 401 JSON.
Route::middleware('auth')->group(function () {
    Route::get('/pegawai/{pegawai}', [PegawaiController::class, 'show'])->name('pegawai.show');
    Route::post('/pegawai', [PegawaiController::class, 'store'])->name('pegawai.store');
    Route::put('/pegawai/{pegawai}', [PegawaiController::class, 'update'])->name('pegawai.update');
    Route::delete('/pegawai/{pegawai}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');
});
