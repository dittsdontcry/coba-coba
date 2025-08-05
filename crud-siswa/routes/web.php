<?php

use App\Http\Controllers\AbsenController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\SiswaController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TokoController;

Route::resource('siswa', SiswaController::class);

Route::resource('absen', AbsenController::class);

Route::resource('student', StudentController::class);

Route::resource('toko', TokoController::class);

Route::resource('absen', AbsenController::class);
Route::resource('produk', ProdukController::class);
