<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Route;

Route::get('/register', [LoginController::class, 'register'])->name('register');
Route::post('/registeruser', [LoginController::class, 'registeruser'])->name('registeruser');
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/loginuser', [LoginController::class, 'loginuser'])->name('loginuser');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/karyawan', [AdminController::class, 'karyawan_all'])->name('karyawan');
    Route::get('/karyawanAdd', [AdminController::class, 'karyawanAdd'])->name('karyawanAdd');
    Route::post('/createKaryawan', [AdminController::class, 'createKaryawan'])->name('createKaryawan');
    Route::get('/editKaryawan/{id}', [AdminController::class, 'editKaryawan'])->name('editKaryawan');
    Route::post('/enroll/{id}', [AdminController::class, 'enroll'])->name('enroll');
    // Route::post('/setmode/{id}', [AdminController::class, 'setmode'])->name('setmode');
    Route::post('/updateKaryawan', [AdminController::class, 'updateKaryawan'])->name('updateKaryawan');
    Route::get('/absen', [AdminController::class, 'presensi'])->name('absen');
    Route::get('/rekapitulasi', [AdminController::class, 'rekapitulasi'])->name('rekapitulasi');
});
