<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::middleware(['auth:api'])->group(function () {

    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Only Admin
    Route::get('/admin/dashboard', function () {
        return "Admin Access Granted";
    })->middleware('role:admin');

    // Only Editor
    Route::get('/editor/dashboard', function () {
        return "Editor Access Granted";
    })->middleware('role:editor');

    // Only User
    Route::get('/user/dashboard', function () {
        return "User Access Granted";
    })->middleware('role:user');
});

Route::post('/password/send-otp', [PasswordResetController::class, 'sendOtp']);
Route::post('/password/verify-otp', [PasswordResetController::class, 'verifyOtp']);
Route::post('/password/reset', [PasswordResetController::class, 'resetPassword']);

