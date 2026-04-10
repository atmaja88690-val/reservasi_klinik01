<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AppointmentSlotController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ChatResponseController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// Public routes — no auth required
Route::get('/banners', [BannerController::class, 'index']);
Route::get('/services', [ServiceController::class, 'index']);
Route::get('/appointment-slots', [AppointmentSlotController::class, 'index']);
Route::get('/messages', [MessageController::class, 'index']);
Route::get('/chat-responses', [ChatResponseController::class, 'index']);

// Auth routes — public
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes — require Bearer token
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::apiResource('appointments', AppointmentController::class)
         ->only(['index', 'store']);

    // Chat pasien
    Route::post('/chat/initiate', [ChatController::class, 'initiate']);
    Route::get('/chat/{sessionId}/messages', [ChatController::class, 'messages']);
    Route::post('/chat/{sessionId}/messages', [ChatController::class, 'sendMessage']);
});
