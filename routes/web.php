<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PemainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PemainController::class, 'beranda'])->name('beranda');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/admin/pemain/pdf', [PemainController::class, 'pdf'])->name('pemain.pdf');
    Route::resource('admin/pemain', PemainController::class)
        ->names('pemain')->parameters(['pemain' => 'pemain']);
});