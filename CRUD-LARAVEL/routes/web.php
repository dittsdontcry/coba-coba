<?php

use App\Http\Controllers\mahasiswaController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('allahuakbar', mahasiswaController::class);

Route::resource('siswa', SiswaController::class);