<?php

use App\Http\Controllers\AlatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublikController;
use Illuminate\Support\Facades\Route;


Route::get('/', [PublikController::class, 'beranda'])->name('beranda');
Route::get('/katalog', [PublikController::class, 'katalog'])->name('katalog');
Route::get('/katalog/{alat}', [PublikController::class, 'detail'])->name('katalog.detail');


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.proses');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');


Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('alat/export-pdf', [AlatController::class, 'exportPdf'])->name('alat.pdf');
    Route::resource('alat', AlatController::class);
});
Route::view('/kontak', 'publik.kontak')->name('kontak');
Route::post('/kontak', [\App\Http\Controllers\PesanController::class, 'store'])->middleware('throttle:5,1')->name('pesan.kirim');
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('pesan', \App\Http\Controllers\PesanController::class)->only(['index', 'show', 'update', 'destroy'])->parameters(['pesan' => 'pesan']);
});
