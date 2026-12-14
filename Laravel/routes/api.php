<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TouristController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ExcursionController;
use App\Http\Controllers\BookingController;
use App\Http\Middleware\RoleMiddleware;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware(['auth:api', RoleMiddleware::class])
    ->group(function () {

        Route::get('/me', [AuthController::class, 'me']);

        Route::get('/users', [UserController::class, 'index']);
        Route::put('/users/{id}/role', [UserController::class, 'updateRole']);

        Route::apiResource('products', ProductController::class);
        Route::apiResource('tourists', TouristController::class);
        Route::apiResource('guides', GuideController::class);
        Route::apiResource('routes', RouteController::class);
        Route::apiResource('excursions', ExcursionController::class);
        Route::apiResource('bookings', BookingController::class);

    });