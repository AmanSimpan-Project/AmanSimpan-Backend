<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;

// tanpa login
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/search', [CategoryController::class, 'search']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);

// diakses setelah login
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::post('/profile/photo', [AuthController::class, 'uploadProfilePhoto']);
    Route::delete('/profile/photo', [AuthController::class, 'deleteProfilePhoto']);

    // khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/dashboard/admin', [DashboardController::class, 'index']);

        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{id}', [CategoryController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

        // Manajemen Pengguna
        Route::get('/users', [UserManagementController::class, 'index']);
        Route::get('/users/statistics', [UserManagementController::class, 'statistics']);
        Route::patch('/users/{id}/status', [UserManagementController::class, 'updateStatus']);

        // moderasi admin
        Route::get('/articles/pending', [AdminArticleController::class, 'index']);
        Route::get('/articles/pending/{id}', [AdminArticleController::class, 'show']);
        Route::patch('/articles/{id}/approve', [AdminArticleController::class, 'approve']);
        Route::patch('/articles/{id}/reject', [AdminArticleController::class, 'reject']);
    });

    // khusus user
    Route::middleware('role:user')->group(function () {
        Route::get('/dashboard/user', [DashboardController::class, 'user']);

        Route::post('/articles', [ArticleController::class, 'store']);

        // artikel milik user
        Route::get('/articles/mine', [ArticleController::class, 'mine']);
        Route::get('/articles/mine/{id}', [ArticleController::class, 'myShow']);

        // edit dan kirim ulang artikel yang ditolak
        Route::patch('/articles/{id}/resubmit', [ArticleController::class, 'update']);

        Route::delete('/articles/{id}', [ArticleController::class, 'destroy']);
    });
});

// artikel publik
Route::get('/home', [HomeController::class, 'index']);
Route::get('/articles', [ArticleController::class, 'index']);
Route::get('/articles/{id}', [ArticleController::class, 'show']);

