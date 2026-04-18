<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\PaymentController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::apiResource('events', EventController::class)->only(['index', 'show']);
    Route::middleware(['role:admin,organizer'])->apiResource('events', EventController::class)->only(['store', 'update', 'destroy']);
    Route::get('events/search', [EventController::class, 'search']);

    Route::middleware(['role:admin,organizer'])->group(function () {
        Route::post('events/{event}/tickets', [TicketController::class, 'store']);
        Route::apiResource('tickets', TicketController::class)->only(['update', 'destroy']);
    });

    Route::middleware(['role:customer'])->group(function () {
        Route::post('tickets/{ticket}/bookings', [BookingController::class, 'store']);
        Route::get('bookings', [BookingController::class, 'index']);
        Route::put('bookings/{booking}/cancel', [BookingController::class, 'cancel']);
    });

    Route::post('bookings/{booking}/payment', [PaymentController::class, 'process']);
    Route::get('payments/{payment}', [PaymentController::class, 'show']);
});
