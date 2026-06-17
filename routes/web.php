<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

/*
|---------------- AUTH ----------------|
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'loginProses']);
    Route::post('/register', [AuthController::class, 'registerProses']);
    Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'resetPasswordProses']);
});

Route::post('/logout', [AuthController::class, 'logout']);

/*
|-------------- PROTECTED -------------|
*/
Route::middleware('auth')->group(function () {

    Route::get('/', function() {
        if (auth()->user()->role === 'admin') {
            return redirect('/admin/dashboard');
        }
        return redirect('/manajer/dashboard');
    });

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->middleware('role:admin');
    Route::get('/manajer/dashboard', [DashboardController::class, 'index'])->middleware('role:manajer');

    // PROFILE
    Route::get('/profile', fn() => view('profile.index'));
    Route::post('/profile/update', [AuthController::class, 'updateProfil']);
    Route::post('/profile/password', [AuthController::class, 'updatePassword']);

    // MASTER
    Route::get('/obat', [App\Http\Controllers\ObatController::class, 'index']);
    Route::post('/obat', [App\Http\Controllers\ObatController::class, 'store'])->middleware('role:admin');
    Route::put('/obat/{id}', [App\Http\Controllers\ObatController::class, 'update'])->middleware('role:admin');
    Route::delete('/obat/{id}', [App\Http\Controllers\ObatController::class, 'destroy'])->middleware('role:admin');
    
    // KATEGORI
    Route::get('/kategori', [App\Http\Controllers\KategoriController::class, 'index']);
    Route::post('/kategori', [App\Http\Controllers\KategoriController::class, 'store'])->middleware('role:admin');
    Route::put('/kategori/{id}', [App\Http\Controllers\KategoriController::class, 'update'])->middleware('role:admin');
    Route::delete('/kategori/{id}', [App\Http\Controllers\KategoriController::class, 'destroy'])->middleware('role:admin');

    // JENIS
    Route::get('/jenis', [App\Http\Controllers\JenisController::class, 'index']);
    Route::post('/jenis', [App\Http\Controllers\JenisController::class, 'store'])->middleware('role:admin');
    Route::put('/jenis/{id}', [App\Http\Controllers\JenisController::class, 'update'])->middleware('role:admin');
    Route::delete('/jenis/{id}', [App\Http\Controllers\JenisController::class, 'destroy'])->middleware('role:admin');

    // SATUAN
    Route::get('/satuan', [App\Http\Controllers\SatuanController::class, 'index']);
    Route::post('/satuan', [App\Http\Controllers\SatuanController::class, 'store'])->middleware('role:admin');
    Route::put('/satuan/{id}', [App\Http\Controllers\SatuanController::class, 'update'])->middleware('role:admin');
    Route::delete('/satuan/{id}', [App\Http\Controllers\SatuanController::class, 'destroy'])->middleware('role:admin');
    
    // SUPPLIER
    Route::get('/supplier', [App\Http\Controllers\SupplierController::class, 'index']);
    Route::post('/supplier', [App\Http\Controllers\SupplierController::class, 'store'])->middleware('role:admin');
    Route::put('/supplier/{id}', [App\Http\Controllers\SupplierController::class, 'update'])->middleware('role:admin');
    Route::delete('/supplier/{id}', [App\Http\Controllers\SupplierController::class, 'destroy'])->middleware('role:admin');

    // TRANSAKSI
    Route::get('/transaksi/{jenis}', [App\Http\Controllers\TransaksiController::class, 'index'])->where('jenis', 'masuk|keluar|kadaluarsa|retur');
    Route::post('/transaksi', [App\Http\Controllers\TransaksiController::class, 'store'])->middleware('role:admin');
    Route::put('/transaksi/{id}', [App\Http\Controllers\TransaksiController::class, 'update'])->middleware('role:admin');
    Route::delete('/transaksi/{id}', [App\Http\Controllers\TransaksiController::class, 'destroy'])->middleware('role:admin');

    // LAPORAN (Bisa diakses Admin & Manajer)
    Route::get('/laporan/masuk', [App\Http\Controllers\LaporanController::class, 'masuk']);
    Route::get('/laporan/keluar', [App\Http\Controllers\LaporanController::class, 'keluar']);
    Route::get('/laporan/masuk/export', [App\Http\Controllers\LaporanController::class, 'exportMasuk']);
    Route::get('/laporan/keluar/export', [App\Http\Controllers\LaporanController::class, 'exportKeluar']);
    Route::get('/laporan/masuk/pdf', [App\Http\Controllers\LaporanController::class, 'exportPdfMasuk']);
    Route::get('/laporan/keluar/pdf', [App\Http\Controllers\LaporanController::class, 'exportPdfKeluar']);
});