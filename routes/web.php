<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParkingSessionController;
use App\Http\Controllers\PricingRuleController;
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

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::put('/dashboard', [DashboardController::class, 'capacityUpdate'])
        ->name('capacity.update');

    Route::get('/sessions', [ParkingSessionController::class, 'index'])
        ->name('sessions.index');

    Route::get('/sessions/{session}', [ParkingSessionController::class, 'show'])
        ->name('sessions.show');

    Route::put('/sessions/{sessionId}', [ParkingSessionController::class, 'update'])
        ->name('sessions.update');

    Route::get('/sessions/{sessionId}/checkout', [ParkingSessionController::class, 'checkout'])
        ->name('sessions.checkout');

    Route::post('/sessions/{sessionId}/checkout', [ParkingSessionController::class, 'completeCheckout'])
        ->name('sessions.checkout.complete');

    Route::post('/sessions/checkin', [ParkingSessionController::class, 'checkin'])
        ->name('sessions.checkin');

    Route::get('/staff', [StaffController::class, 'index'])
        ->name('staff.index');

    Route::put('/staff/{userId}', [StaffController::class, 'update'])
        ->name('staff.update');

    Route::post('/staff', [StaffController::class, 'register'])
        ->name('staff.register');

    Route::get('/pricing-rules', [PricingRuleController::class, 'index'])
        ->name('pricing-rules.index');

    Route::post('/pricing-rules/store', [PricingRuleController::class, 'create'])
        ->name('pricing-rules.store');

    Route::put('/pricing-rules/{pricingRuleId}', [PricingRuleController::class, 'update'])
        ->name('pricing-rules.update');

    Route::delete('/pricing-rules/{pricingRuleId}', [PricingRuleController::class, 'destroy'])
        ->name('pricing-rules.destroy');
});

