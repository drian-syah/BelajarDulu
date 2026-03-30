<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoryAdminController;
use App\Http\Controllers\HistorySiswaController;
use App\Http\Controllers\PengaduanAdminController;
use App\Http\Controllers\PengaduanSiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});
// Dashboard Admin dan Siswa
Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
// Menu Admin
Route::get('admin/pengaduan', [PengaduanAdminController::class, 'index'])->name('pengaduanA');

Route::get('admin/history', [HistoryAdminController::class, 'index'])->name('HistoryA');

Route::get('admin/kategori', [HistoryAdminController::class, 'index'])->name('Kategori');

// Menu Siswa
Route::get('siswa/pengaduan', [PengaduanSiswaController::class, 'index'])->name('pengaduanS');
Route::get('siswa/pengaduan/input-aspirasi', [PengaduanSiswaController::class, 'create'])->name('inputAspirasi');
Route::get('siswa/history', [HistorySiswaController::class, 'index'])->name('historyS');