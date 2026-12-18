<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\PendapatanController;
use App\Http\Controllers\Admin\PengeluaranController;
use App\Http\Controllers\Admin\RuanganController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\User\TagihanController;
use App\Http\Middleware\Akses;
use App\Http\Middleware\AksesSudahLogin;
use Illuminate\Support\Facades\Route;

Route::get('/',[LandingController::class,'index'])->name('landing-page');

Route::middleware([AksesSudahLogin::class])->group(function () {
    Route::get('/login',[AuthController::class,'index'])->name('login');
    Route::post('/login',[AuthController::class,'login'])->name('login.post');
});

Route::middleware([Akses::class])->group(function () {
    Route::get('/logout',[AuthController::class,'logout'])->name('logout');
});

Route::group([
'prefix' => 'user',
'middleware' => [Akses::class]
], function () {

    Route::get('/tagihan',[TagihanController::class,'index'])->name('tagihan');

    Route::get('/tagihan/detail/{tagihan:bill_number}',[TagihanController::class,'show'])->name('tagihan.detail');
    Route::post('/payment/callback',[PaymentController::class,'handdleCallback'])->name('payment.callback');
});

Route::group([
'prefix' => 'admin',
'middleware' => [Akses::class]
], function () {
    Route::get('/',[DashboardController::class,'index'])->name('dashboard.admin');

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
    Route::delete('/fasilitas/{id}',[FasilitasController::class,'destroy'])->name('fasilitas.delete');
    Route::get('/fasilitas/show/{id}',[FasilitasController::class,'show'])->name('fasilitas.show');
    Route::delete('/fasilitas/{fasilitas}/ruangan/{ruangan}',[FasilitasController::class,'detach'])->name('fasilitas.detach');

    Route::get('/pendapatan',[PendapatanController::class,'index'])->name('pendapatan');
    Route::get('/pendapatan/create',[PendapatanController::class,'create'])->name('pendapatan.create');
    Route::post('/pendapatan/create',[PendapatanController::class,'store'])->name('pendapatan.post');

    Route::get('/pendapatan/{id}',[PendapatanController::class,'edit'])->name('pendapatan.edit');
    Route::put('/pendapatan/{id}',[PendapatanController::class,'update'])->name('pendapatan.update');
    Route::get('/pendapatan/download/pdf',[PendapatanController::class,'allpdf'])->name('pdf');
    Route::delete('/pendapatan/{id}',[PendapatanController::class,'destroy'])->name('pendapatan.delete');
    
    
});

// Route::prefix('admin')->group( function () {


// });