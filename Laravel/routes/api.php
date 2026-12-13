<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TouristController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ExcursionController;
use App\Http\Controllers\BookingController;

Route::get('/products', [ProductController::class, 'getProducts']);

Route::get('/products/{id}', [ProductController::class, 'getProductItem']);

Route::post('/products', [ProductController::class, 'createProduct']);

Route::put('/products/{id}', [ProductController::class, 'updateProduct']);

Route::delete('/products/{id}', [ProductController::class, 'deleteProduct']);
Route::apiResource('tourists', TouristController::class);
Route::apiResource('guides', GuideController::class);
Route::apiResource('routes', RouteController::class);
Route::apiResource('excursions', ExcursionController::class);
Route::apiResource('bookings', BookingController::class);