<?php

use App\Http\Controllers\AuthController;
use App\Models\Buku;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PenerbitController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::get('auth/login', 'showLogin')->name('auth.login');
    Route::get('auth/registrasi','showRegistrasi')->name('auth.registrasi');
    Route::post('auth/login', 'login')->name('login');
    Route::post('auth/registrasi','registrasi')->name('registrasi');
});
Route::post('auth/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->controller(BukuController::class)->group(function () {
    Route::get('/barang', 'index')->name('barang.index');
    Route::post('/barang', 'store')->name('barang.store')->can('create',\App\Models\Buku::class );
    Route::get('/create', 'create')->name('barang.create')->can('create', \app\Models\Buku::class);
    Route::get('/barang/{id}', 'show')->name('barang.show');
    Route::resource('barang', BukuController::class);
    Route::delete('/barang/{id}', 'destroy')->name('barang.destroy')->can('create', 'buku');
});
Route::get('/penerbit/{id}', [PenerbitController::class, 'penerbit'])->name('penerbit.show')->middleware('auth');
