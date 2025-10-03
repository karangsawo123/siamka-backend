<?php

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// // 🔑 Route Autentikasi
// Route::post('/login', [AuthController::class, 'login']);
// Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
// Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');

