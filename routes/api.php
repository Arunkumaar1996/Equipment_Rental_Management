<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EquipmentApiController;
use App\Http\Controllers\Api\BookingApiController;
use App\Http\Controllers\Api\TrackingApiController;

Route::prefix('v1')->middleware('throttle:60,1')->group(function () {
    // Public APIs
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::get('/equipment', [EquipmentApiController::class, 'index']);
    Route::get('/equipment/{id}', [EquipmentApiController::class, 'show']);
    Route::get('/categories', [EquipmentApiController::class, 'categories']);

    // GPS Telemetry Location Ingestion (can be called by device with API key/token)
    Route::post('/equipment/{id}/location', [TrackingApiController::class, 'storeLocation']);

    // Protected APIs
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/profile', [AuthController::class, 'profile']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::post('/bookings/calculate', [BookingApiController::class, 'calculatePrice']);
        Route::post('/bookings', [BookingApiController::class, 'store']);
        Route::get('/bookings', [BookingApiController::class, 'index']);
        Route::get('/bookings/{id}', [BookingApiController::class, 'show']);
        Route::post('/bookings/{id}/cancel', [BookingApiController::class, 'cancel']);

        Route::get('/tracking/{equipmentId}', [TrackingApiController::class, 'getEquipmentTrack']);
    });
});
