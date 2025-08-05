<?php

use App\Http\Controllers\doktorController;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return view('welcome');
});
// Route::get('/sekolah/{nama}/{alamat}/{guru}', function ($nama,$alamat,$guru){
//     return "menampilkan data nama sekolah $nama alamatnya $alamat dan guru $guru";

// });

Route::get('doktor',[doktorController::class,'doktor']);
Route::get('pasien',[doktorController::class,'pasien']);
Route::get('gallery',[doktorController::class,'gallery']);


