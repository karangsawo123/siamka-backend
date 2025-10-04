<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ManajemenController;

// 🔑 Auth
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');

// 👑 Admin routes
Route::middleware(['auth:sanctum', 'role:Admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index']);
});

// 🙋 User routes
Route::middleware(['auth:sanctum', 'role:User'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'index']);
});

// 📊 Manajemen routes
Route::middleware(['auth:sanctum', 'role:Manajemen'])->group(function () {
    Route::get('/manajemen/dashboard', [ManajemenController::class, 'index']);
});
