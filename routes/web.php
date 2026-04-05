<?php

use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AuthManualController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

//manajemen data buku

Route::middleware(['auth'])->group(function () {
    Route::resource('kategori', KategoriController::class);
    Route::resource('penerbit', PenerbitController::class);
    Route::resource('buku', BukuController::class);

});



//login logout manual
Route::get('/login', [App\Http\Controllers\AuthManualController::class, 'index'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthManualController::class, 'loginProses'])->name('loginProses');
Route::get('/register', [AuthManualController::class, 'register'])->name('register');
Route::post('/register-proses', [AuthManualController::class, 'RegisterProses'])->name('registerProses');
Route::post('/logout', [App\Http\Controllers\AuthManualController::class, 'logout'])->name('logout');
