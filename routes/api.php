<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LevelController;
use App\Http\Controllers\Api\LessonController;

// مسارات عامة (لا تحتاج تسجيل دخول)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// مسارات محمية (تحتاج توكن)
Route::middleware('auth:sanctum')->group(function () {
    
    // المصادقة
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // المستويات (Levels)
    Route::get('/levels', [LevelController::class, 'index']);

    // الدروس (Lessons)
    Route::get('/lessons', [LessonController::class, 'index']);
    Route::get('/lessons/{id}', [LessonController::class, 'show']);
    
    // (سنضيف مسارات المحادثة هنا لاحقاً)
});