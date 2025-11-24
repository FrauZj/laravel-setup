<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TelegramWebhookController;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/telegram/webhook', [TelegramWebhookController::class, 'handle']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::resource('/projects', ProjectController::class);
    // Route::get('/projects', [ProjectController::class, 'index']);
    // Route::post('/projects', [ProjectController::class, 'store']);
    // Route::get('/projects/{project}', [ProjectController::class, 'show']);
    // Route::put('/projects/{project}', [ProjectController::class, 'update']);
    // Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);

    // Route::get('/projects/{project}/tasks', [ProjectController::class, 'projectTasks']);
    Route::post('/projects/{project}/tasks', [TaskController::class, 'store']);

    Route::get('/tasks', [TaskController::class, 'show']);
    Route::get('/tasks/{task}', [TaskController::class, 'show']);
    Route::put('/tasks/{task}', [TaskController::class, 'update']);
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);

    Route::get('/tasks/{task}/comments', [CommentController::class, 'index']);
    Route::post('/tasks/{task}/comments', [CommentController::class, 'store']);
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);
});


