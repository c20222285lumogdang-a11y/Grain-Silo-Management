<?php

use Illuminate\Support\Facades\Route;
<<<<<<< HEAD
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
=======
use App\Http\Controllers\GrainDepositController;
use App\Http\Controllers\QualityInspectionController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;

// ROOT PAGE - REDIRECT TO LOGIN
Route::get('/', function () {
    return redirect()->route('login');
});

// GUEST ROUTES (SIGN UP AND LOG IN)
Route::middleware('guest')->group(function () {

    // SIGN UP
    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->name('register.store');

    // LOG IN
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');

});

// AUTHENTICATED USER ROUTES
Route::middleware(['auth'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // FARMER ROUTES
    Route::resource('farmers', FarmerController::class);

    // GRAIN DEPOSIT ROUTES
    Route::resource(
        'grain-deposits',
        GrainDepositController::class
    );

    // QUALITY INSPECTION ROUTES
    Route::resource(
        'quality-inspections',
        QualityInspectionController::class
    );

    // LOG OUT
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

});
>>>>>>> 32205a5 (deployment)
