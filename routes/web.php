<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrgChartController;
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

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Struktur organisasi hanya untuk Manager (BR-04): dicek di server lewat middleware, bukan hanya disembunyikan di navbar.
Route::middleware(['auth', 'manager'])->group(function () {
    Route::get('/struktur-organisasi', [OrgChartController::class, 'index'])->name('struktur-organisasi.index');
    Route::get('/struktur-organisasi/data', [OrgChartController::class, 'data'])->name('struktur-organisasi.data');
});

// Dashboard untuk semua yang login; cakupan datanya (bawahan atau diri sendiri) ditentukan di QuizAnalyticsService (BR-05).
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/data', [DashboardController::class, 'data'])->name('dashboard.data');
});
