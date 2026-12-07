<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParkingSessionController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/sessions', [ParkingSessionController::class, 'index'])
    ->name('sessions.index')
    ->middleware('auth');

Route::get('/sessions/{session}', [ParkingSessionController::class, 'show'])
    ->name('sessions.show')
    ->middleware('auth');

Route::put('/sessions/{sessionId}', [ParkingSessionController::class, 'update'])
    ->name('sessions.update')
    ->middleware('auth');

Route::get('/sessions/{sessionId}/checkout', [ParkingSessionController::class, 'checkout'])
    ->name('sessions.checkout')
    ->middleware('auth');

Route::post('/sessions/{sessionId}/checkout', [ParkingSessionController::class, 'completeCheckout'])
    ->name('sessions.checkout.complete')
    ->middleware('auth');

Route::post('/sessions/checkin', [ParkingSessionController::class, 'checkin'])
    ->name('sessions.checkin')
    ->middleware('auth');

Route::get('/staff', [StaffController::class, 'index'])
    ->name('staff.index')
    ->middleware('auth');

Route::put('/staff/{userId}', [StaffController::class, 'update'])
    ->name('staff.update')
    ->middleware('auth');

Route::post('/staff', [StaffController::class, 'register'])
    ->name('staff.register')
    ->middleware('auth');
