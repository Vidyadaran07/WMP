<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [\App\Http\Controllers\Api\AuthController::class, 'register']);
Route::post('/login', [\App\Http\Controllers\Api\AuthController::class, 'login']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [\App\Http\Controllers\Api\AuthController::class, 'logout']);
    Route::get('/me', [\App\Http\Controllers\Api\AuthController::class, 'me']);

    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\Api\DashboardController::class, 'index']);

    // Projects
    Route::get('/projects', [\App\Http\Controllers\Api\ProjectController::class, 'index']);
    Route::get('/projects/{project}', [\App\Http\Controllers\Api\ProjectController::class, 'show']);

    // Quotations
    Route::get('/quotations', [\App\Http\Controllers\Api\QuotationController::class, 'index']);
    Route::get('/quotations/{quotation}', [\App\Http\Controllers\Api\QuotationController::class, 'show']);
    Route::post('/quotations/{quotation}/accept', [\App\Http\Controllers\Api\QuotationController::class, 'accept']);
    Route::post('/quotations/{quotation}/reject', [\App\Http\Controllers\Api\QuotationController::class, 'reject']);

    // Bills
    Route::get('/bills', [\App\Http\Controllers\Api\BillController::class, 'index']);
    Route::get('/bills/{bill}', [\App\Http\Controllers\Api\BillController::class, 'show']);

    // Notifications
    Route::get('/notifications', [\App\Http\Controllers\Api\NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [\App\Http\Controllers\Api\NotificationController::class, 'unreadCount']);
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\Api\NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all', [\App\Http\Controllers\Api\NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{id}', [\App\Http\Controllers\Api\NotificationController::class, 'destroy']);
});
