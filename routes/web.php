<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\GrainTypeController;
use App\Http\Controllers\GrainDepositController;
use App\Http\Controllers\SiloBinController;
use App\Http\Controllers\QualityInspectionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// ROOT PAGE
Route::get('/', function () {
    return redirect()->route('login');
});

// GUEST ROUTES
Route::middleware('guest')->group(function () {

    // REGISTRATION
    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->name('register.store');

    // LOGIN
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');

});

// AUTHENTICATED ROUTES
Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // FARMER MANAGEMENT
    Route::resource('farmers', FarmerController::class);

    // GRAIN TYPE MANAGEMENT
    Route::resource('grain-types', GrainTypeController::class);

    // GRAIN DEPOSIT MANAGEMENT
    Route::resource('grain-deposits', GrainDepositController::class);

    // SILO BIN MANAGEMENT
    Route::resource('silo-bins', SiloBinController::class);

    // QUALITY INSPECTION MANAGEMENT
    Route::resource('quality-inspections', QualityInspectionController::class);

    // LOGOUT
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

});
