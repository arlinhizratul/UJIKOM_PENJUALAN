<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\DetailPesananController;
use App\Http\Controllers\UserController;





// ===============================
// HALAMAN AWAL
// ===============================
Route::get('/', function () {
    return view('home.dashboard');

});

 // ===============================
// USER
// ===============================
Route::resource('user', userController::class);



// ===============================
// MENU MAKANAN/MINUMAN
// ===============================
Route::resource('menu', MenuController::class);


// ===============================
// PESANAN
// ===============================
Route::resource('pesanan', PesananController::class);



// ===============================
// DETAIL PESANAN (OTOMATIS)
// ===============================
Route::resource('detail-pesanan', DetailPesananController::class);

