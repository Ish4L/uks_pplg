<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\KunjunganController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/siswa/export-pdf', [SiswaController::class, 'exportPdf'])->name('siswa.exportPdf');
Route::resource('siswa', SiswaController::class);

Route::get('/obat/export-pdf', [ObatController::class, 'exportPdf'])->name('obat.exportPdf');
Route::resource('obat', ObatController::class);

Route::get('/kunjungan/export-pdf', [KunjunganController::class, 'exportPdf'])->name('kunjungan.exportPdf');
Route::resource('kunjungan', KunjunganController::class);