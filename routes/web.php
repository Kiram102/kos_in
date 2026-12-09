<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\RuanganController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function () {
    Route::get('/login',[AuthController::class,'index']);
    Route::post('/login',[AuthController::class,'login'])->name('login.post');
});

Route::prefix('admin')->group( function () {
    Route::get('/',[DashboardController::class,'index'])->name('dashboard');

    Route::get('/user',[UserController::class,'index'])->name('user');
    Route::get('/user/create',[UserController::class,'create'])->name('user.create');
    Route::post('/user',[UserController::class,'store'])->name('user.post');
    Route::delete('/user/{id}',[UserController::class,'destroy'])->name('user.delete');
    Route::get('/user/{id}',[UserController::class,'edit'])->name('user.edit');
    Route::put('/user/{id}',[UserController::class,'update'])->name('user.update');

    Route::get('/ruangan',[RuanganController::class,'index'])->name('ruangan');
    Route::get('/ruangan/create',[RuanganController::class,'create'])->name('ruangan.create');
    Route::post('/ruangan/create',[RuanganController::class,'store'])->name('ruangan.store');
    Route::delete('/ruangan/{id}',[RuanganController::class,'destroy'])->name('ruangan.delete');
    Route::get('/ruangan/{id}',[RuanganController::class,'edit'])->name('ruangan.edit');
    Route::put('/ruangan/{id}',[RuanganController::class, 'update'])->name('ruangan.update');

    Route::get('/fasilitas',[FasilitasController::class,'index'])->name('fasilitas');
    Route::get('/fasilitas/create',[FasilitasController::class,'create'])->name('fasilitas.create');
    Route::post('/fasilitas/create',[FasilitasController::class,'store'])->name('fasilitas.post');
    Route::get('/fasilitas/{id}',[FasilitasController::class,'edit'])->name('fasilitas.edit');
    Route::put('/fasilitas/{id}',[FasilitasController::class,'update'])->name('fasilitas.update');
});