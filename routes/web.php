<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiKeluarController;
use App\Http\Controllers\TransaksiMasukController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ManajemenUserController;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Controllers\AuthController;

// --- Rute Landing Page (Publik) ---
Route::get('/', function () {
    return view('landing');
})->name('landing');

// --- Rute Autentikasi ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- Rute Terproteksi (Harus Login) ---
Route::middleware('auth')->group(function () {
    
    // Dashboard (URL diubah dari '/' menjadi '/dashboard')
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Master Data 
    Route::get('/barang/export', [BarangController::class, 'export'])->name('barang.export');
    Route::resource('barang', BarangController::class);
    
    // Transaksi
    Route::resource('barang-masuk', TransaksiMasukController::class);
    
    // Fitur Cetak Tanda Terima 
    Route::get('/barang-keluar/{id}/cetak', [TransaksiKeluarController::class, 'cetak'])->name('barang-keluar.cetak');
    Route::resource('barang-keluar', TransaksiKeluarController::class);
    
    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::post('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
    
    // Pengaturan & Manajemen User
    Route::resource('manajemen-user', ManajemenUserController::class);
    
    // Aktivitas User
    Route::get('/aktivitas-user', [LogAktivitasController::class, 'index'])->name('aktivitas-user.index');
});