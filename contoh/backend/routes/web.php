<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;

Route::get('/', fn () => redirect()->route('admin.login'));

// Admin auth (no middleware)
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin pages (protected)
Route::prefix('admin')->middleware('admin.auth')->group(function () {
    Route::get('/dashboard', fn () => view('admin.dashboard'))->name('admin.dashboard');
    Route::get('/appointments', fn () => view('admin.appointments'))->name('admin.appointments');
    Route::get('/doctors', fn () => view('admin.doctors'))->name('admin.doctors');
    Route::get('/chat', fn () => view('admin.chat'))->name('admin.chat');
});
