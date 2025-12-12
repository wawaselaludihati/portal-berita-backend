<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\NewsController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- PUBLIC ROUTES (Bisa diakses siapa saja) ---
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::get('news', [NewsController::class, 'index']);     // Lihat semua berita
Route::get('news/{id}', [NewsController::class, 'show']); // Lihat 1 berita

// --- PRIVATE ROUTES (Harus Login / Pakai Token) ---
Route::middleware('auth:api')->group(function () {
    
    // INI YANG SEBELUMNYA HILANG:
    Route::post('news', [NewsController::class, 'store']); // Upload Berita
    
    Route::post('news/{id}/comment', [NewsController::class, 'storeComment']); // Komentar
});