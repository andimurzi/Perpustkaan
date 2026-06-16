<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

Route::middleware(['auth'])->group(function () {
    Route::get('/',[BukuController::class, 'index']);
    Route::get('/tabel',[BukuController::class, 'tabel']);
    Route::get('/edit/{id}', [BukuController::class, 'edit']);
    Route::post('/simpanBuku', [BukuController::class, 'simpanBuku']);
    Route::post('/simpanEdit/{id}', [BukuController::class, 'updateBuku']);
    Route::delete('/deleteBuku/{id}', [BukuController::class, 'deleteBuku']);
});

Route::get('/searchBuku', [BukuController::class, 'searchBuku']);

Route::get('/login', [BukuController::class, 'login'])->name('login');
Route::post('/simpanLogin', [BukuController::class, 'simpanLogin']);

Route::get('/register', [BukuController::class, 'register']);
Route::post('/simpanDaftar', [BukuController::class, 'simpanDaftar']);

Route::post('/logout', [BukuController::class, 'logout']);
