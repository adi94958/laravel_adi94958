<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RumahSakitController;
use App\Http\Controllers\PasienController;

Route::get('/', fn() => redirect()->route('rumah-sakit.index'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('rumah-sakit/datatable', [RumahSakitController::class, 'datatable'])
        ->name('rumah-sakit.datatable');
    Route::resource('rumah-sakit', RumahSakitController::class);

    Route::get('pasien/datatable', [\App\Http\Controllers\PasienController::class, 'datatable'])
        ->name('pasien.datatable');
    Route::resource('pasien', \App\Http\Controllers\PasienController::class);
});
