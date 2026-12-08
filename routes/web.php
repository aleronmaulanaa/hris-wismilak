<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/pegawai');

// Sementara halaman statis; diganti PegawaiController@index di Fase 3.
Route::view('/pegawai', 'pegawai.index')->name('pegawai.index');
