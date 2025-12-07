<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\LikeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ==========================
// 1. PUBLIC ROUTES (Tanpa Login)
// ==========================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


// ==========================
// 2. PROTECTED ROUTES (Harus Login)
// ==========================
Route::group(['middleware' => ['auth:sanctum']], function () {

    // --- User & Auth ---
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']); // Endpoint Profile Baru
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // --- Feature: My Team CRUD ---
    Route::get('/teams', [TeamController::class, 'index']);       // Read Team
    Route::post('/teams', [TeamController::class, 'store']);      // Add to Team
    Route::put('/teams/{id}', [TeamController::class, 'update']); // Rename Pokemon
    Route::delete('/teams/{id}', [TeamController::class, 'destroy']); // Remove from Team

    // --- Feature: Likes ---
    Route::get('/likes', [LikeController::class, 'index']);  // Ambil SEMUA ID like sekaligus (Optimasi)
    Route::post('/like', [LikeController::class, 'toggle']); // Like/Unlike Action

});