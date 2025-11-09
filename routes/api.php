<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes (no authentication required)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (authentication required)
Route::middleware(['auth:sanctum', 'log.api'])->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Project routes
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/{project}', [ProjectController::class, 'show']);
    
    // Admin only routes for projects
    Route::middleware(['permission:projects.create'])->group(function () {
        Route::post('/projects', [ProjectController::class, 'store']);
    });
    
    Route::middleware(['permission:projects.update'])->group(function () {
        Route::put('/projects/{project}', [ProjectController::class, 'update']);
    });
    
    Route::middleware(['permission:projects.delete'])->group(function () {
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);
    });

    // Task routes
    Route::get('/projects/{project}/tasks', [TaskController::class, 'index']);
    Route::get('/tasks/{task}', [TaskController::class, 'show']);
    
    // Manager only routes for tasks
    Route::middleware(['permission:tasks.create'])->group(function () {
        Route::post('/projects/{project}/tasks', [TaskController::class, 'store']);
    });
    
    // Manager or assigned user can update
    Route::middleware(['permission:tasks.update'])->group(function () {
        Route::put('/tasks/{task}', [TaskController::class, 'update']);
    });
    
    Route::middleware(['permission:tasks.delete'])->group(function () {
        Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);
    });

    // Comment routes
    Route::get('/tasks/{task}/comments', [CommentController::class, 'index']);
    Route::middleware(['permission:comments.create'])->group(function () {
        Route::post('/tasks/{task}/comments', [CommentController::class, 'store']);
        Route::post('/projects/{project}/comments', [CommentController::class, 'storeOnProject']);
    });

    // Notification routes (v1)
    Route::prefix('v1/notifications')->name('notifications.')->group(function () {
        Route::post('/register-token', [NotificationController::class, 'registerToken'])->name('register-token');
        Route::patch('/remove-token/{deviceId}', [NotificationController::class, 'removeToken'])->name('remove-token');
        Route::get('/devices', [NotificationController::class, 'listDevices'])->name('devices');
        Route::post('/send-notification', [NotificationController::class, 'sendNotification'])->name('send-notification');
        Route::post('/send-notification-all', [NotificationController::class, 'sendNotificationAll'])->name('send-notification-all');
    });
});

