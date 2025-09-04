<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SongController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public routes
Route::get('/songs/top', [SongController::class, 'topSongs']);
Route::get('/songs', [SongController::class, 'index']);
Route::post('/songs/suggest', [SongController::class, 'suggest']);

// Auth routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    
    // Admin routes
    Route::get('/admin/songs/pending', [SongController::class, 'pendingSongs']);
    Route::post('/admin/songs/{song}/approve', [SongController::class, 'approve']);
    Route::post('/admin/songs/{song}/reject', [SongController::class, 'reject']);
    Route::apiResource('admin/songs', SongController::class)->except(['index', 'show']);
});
