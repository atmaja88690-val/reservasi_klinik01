<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned the "api" middleware group. Make something great!
|
*/

// Public auth routes
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Protected auth routes
Route::prefix('auth')->middleware('jwt.auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::get('/me', [AuthController::class, 'me']);
});

// Patient routes (protected)
Route::middleware(['jwt.auth', 'role:patient'])->group(function () {
    // Appointments
    Route::get('/appointments', [\App\Http\Controllers\AppointmentController::class, 'index']);
    Route::post('/appointments', [\App\Http\Controllers\AppointmentController::class, 'store']);
    Route::patch('/appointments/{id}/cancel', [\App\Http\Controllers\AppointmentController::class, 'cancel']);

    // Notifications
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index']);
    Route::patch('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead']);

    // Chat
    Route::post('/chats', [\App\Http\Controllers\ChatController::class, 'initiate']);
    Route::get('/chats/{sessionId}/messages', [\App\Http\Controllers\ChatController::class, 'messages']);
    Route::post('/chats/{sessionId}/messages', [\App\Http\Controllers\ChatController::class, 'sendMessage']);
});

// Public slot listing
Route::middleware('jwt.auth')->get('/slots', [\App\Http\Controllers\SlotController::class, 'index']);

// Admin routes (protected)
Route::prefix('admin')->middleware(['jwt.auth', 'role:admin'])->group(function () {
    // Doctors
    Route::get('/doctors', [\App\Http\Controllers\DoctorController::class, 'index']);
    Route::post('/doctors', [\App\Http\Controllers\DoctorController::class, 'store']);
    Route::put('/doctors/{id}', [\App\Http\Controllers\DoctorController::class, 'update']);
    Route::delete('/doctors/{id}', [\App\Http\Controllers\DoctorController::class, 'destroy']);

    // Slots
    Route::post('/slots', [\App\Http\Controllers\SlotController::class, 'store']);
    Route::put('/slots/{id}', [\App\Http\Controllers\SlotController::class, 'update']);
    Route::delete('/slots/{id}', [\App\Http\Controllers\SlotController::class, 'destroy']);

    // Appointments
    Route::get('/appointments', [\App\Http\Controllers\AppointmentController::class, 'adminIndex']);
    Route::patch('/appointments/{id}/status', [\App\Http\Controllers\AppointmentController::class, 'updateStatus']);
    Route::get('/statistics', [\App\Http\Controllers\AppointmentController::class, 'statistics']);

    // Chat
    Route::get('/chats', [\App\Http\Controllers\ChatController::class, 'adminIndex']);
    Route::post('/chats/{sessionId}/messages', [\App\Http\Controllers\ChatController::class, 'adminSendMessage']);
});
