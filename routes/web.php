<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ReportController::class, 'landing']);
Route::get('/dashboard', [ReportController::class, 'index'])->name('dashboard');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::post('/reports', [ReportController::class, 'store']);

    Route::middleware('role:admin')->group(function () {
        Route::patch('/reports/{report}/status', [ReportController::class, 'updateStatus']);
        Route::delete('/reports/{report}', [ReportController::class, 'destroy']);
        Route::patch('/evacuations/{site}/toggle', [ReportController::class, 'toggleEvacuation']);
    Route::post('/evacuations', [ReportController::class, 'storeEvacuation']);
    Route::delete('/evacuations/{site}', [ReportController::class, 'destroyEvacuation']);
        });
});