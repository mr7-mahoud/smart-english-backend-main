<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

// مسارات عامة (لا تحتاج تسجيل دخول)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// مسارات محمية (تحتاج توكن)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    // سنضيف مسارات الدروس والمحادثة هنا لاحقاً
});