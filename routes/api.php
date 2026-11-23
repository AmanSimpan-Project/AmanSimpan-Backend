<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// tanpa login
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// diakses setelah login
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

// route khusus admin
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    // Nanti route khusus admin ditambahkan di sini.
});

// route khusus user
Route::middleware(['auth:sanctum', 'role:user'])->prefix('user')->group(function () {
    // Nanti route khusus user ditambahkan di sini.
});
