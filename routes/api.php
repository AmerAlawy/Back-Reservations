<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ShalehController;
use App\Http\Controllers\BookingController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    // مسارات الشاليهات
    Route::post('/shaleh', [ShalehController::class, 'createShaleh']);
    Route::get('/shalehs', [ShalehController::class, 'getAllShalehs']);
    Route::get('/my-shalehs', [ShalehController::class, 'myShalehs']);
    Route::get('/shalehs/{id}', [ShalehController::class, 'show']);

    // مسارات الحجوزات
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/my-bookings', [BookingController::class, 'myBookings']);
    

    // مسارات المدير
    Route::middleware('admin')->prefix('admin')->group(function () {

        // إدارة الشاليهات
        Route::get('/shalehs/pending', [ShalehController::class, 'pendingShalehs']);
        Route::patch('/shalehs/{id}/approve', [ShalehController::class, 'approveShaleh']);
        Route::patch('/shalehs/{id}/reject', [ShalehController::class, 'rejectShaleh']);

        // إدارة الحجوزات
        Route::get('/bookings/pending', [BookingController::class, 'pendingBookings']);
        Route::patch('/bookings/{id}/approve', [BookingController::class, 'approveBooking']);
        Route::patch('/bookings/{id}/reject', [BookingController::class, 'rejectBooking']);
    });
});
