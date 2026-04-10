<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ChatResponseController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ChatController as AdminChatController;

Route::get('/', fn () => redirect()->route('admin.login'));

// Auth routes (no middleware)
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Protected admin routes
Route::prefix('admin')->middleware('admin.auth')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');

    Route::resource('services', ServiceController::class)->except(['show']);
    Route::resource('banners', BannerController::class)->except(['show']);
    Route::resource('messages', MessageController::class)->except(['show']);
    Route::resource('chat-responses', ChatResponseController::class)->except(['show']);

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}/edit-role', [UserController::class, 'editRole'])->name('users.edit-role');
    Route::patch('/users/{id}/update-role', [UserController::class, 'updateRole'])->name('users.update-role');

    // Chat pasien
    Route::get('/chat', [AdminChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{sessionId}', [AdminChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{sessionId}/send', [AdminChatController::class, 'send'])->name('chat.send');
    Route::get('/chat/{sessionId}/poll', [AdminChatController::class, 'poll'])->name('chat.poll');
});
