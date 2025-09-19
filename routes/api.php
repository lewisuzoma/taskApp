<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\TaskController;
use App\Http\Controllers\API\TaskListController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public tasks read
Route::get('/tasks', [TaskController::class, 'index']);
Route::get('/tasks/{task}', [TaskController::class, 'show']);

// Protected
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Admin-only (enforced by policy)
    Route::apiResource('tasks', TaskController::class)->only(['store','update','destroy']);

    // Lists for users
    Route::apiResource('lists', TaskListController::class);
    Route::get('my-lists', [TaskListController::class,'index']); // returns user's lists; keep alias for frontend
});
