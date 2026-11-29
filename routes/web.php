<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('pesanan.index');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('pelanggan', PelangganController::class)->except(['show']);
    Route::resource('layanan', LayananController::class)->except(['show']);
    Route::resource('pesanan', PesananController::class)->except(['show']);
    Route::resource('pembayaran', PembayaranController::class)->except(['show']);
});