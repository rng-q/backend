<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\AnalisisController;
use App\Http\Controllers\SentimenController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AUTH (Umum)
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
Route::middleware('auth:sanctum')->get('/me', [AuthController::class, 'me']);

/*
|--------------------------------------------------------------------------
| MAHASISWA
|--------------------------------------------------------------------------
*/
Route::post('/login-mahasiswa', [MahasiswaController::class, 'login']);
Route::post('/mahasiswa/register', [MahasiswaController::class, 'register']);
Route::get('/mahasiswa/komentar', [MahasiswaController::class, 'komentarList']);
Route::post('/mahasiswa/komentar', [KomentarController::class, 'store']); // kirim komentar + analisis otomatis

/*
|--------------------------------------------------------------------------
| ADMIN (Hanya untuk user dengan role admin)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/admin/komentar', [KomentarController::class, 'indexAdmin']);     // lihat semua komentar
    Route::delete('/admin/komentar/{id}', [KomentarController::class, 'destroy']); // hapus komentar
    Route::get('/admin/statistik-sentimen', [AnalisisController::class, 'statistikSentimen']); // lihat statistik
});

/*
|--------------------------------------------------------------------------
| ANALISIS MANUAL (opsional)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->post('/analisis', [SentimenController::class, 'analisis']);
