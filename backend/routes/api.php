<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\JournalController;
use App\Http\Controllers\Api\AnalysisController;
use App\Http\Controllers\Api\RecommendationController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\CommunityController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::prefix('v1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::delete('/profile', [AuthController::class, 'deleteAccount']);

    // Journals
    Route::apiResource('journals', JournalController::class);

    // Analysis Results
    Route::get('/analysis-results', [AnalysisController::class, 'index']);
    Route::get('/analysis-results/latest', [AnalysisController::class, 'latest']);
    Route::get('/analysis-results/weekly-trend', [AnalysisController::class, 'weeklyTrend']);

    // Recommendations
    Route::get('/recommendations', [RecommendationController::class, 'index']);
    Route::get('/daily-affirmation', [RecommendationController::class, 'dailyAffirmation']);

    // AI Chat
    Route::get('/chat/conversations', [ChatController::class, 'index']);
    Route::get('/chat/conversations/{id}', [ChatController::class, 'show']);
    Route::post('/chat/send', [ChatController::class, 'sendMessage']);
    Route::delete('/chat/conversations/{id}', [ChatController::class, 'destroy']);

    // Community
    Route::get('/community/stories', [CommunityController::class, 'index']);
    Route::post('/community/share', [CommunityController::class, 'share']);
    Route::delete('/community/stories/{id}', [CommunityController::class, 'unshare']);
    Route::post('/community/stories/{id}/react', [CommunityController::class, 'react']);
    Route::post('/community/stories/{id}/comment', [CommunityController::class, 'comment']);
    Route::get('/community/stories/{id}/comments', [CommunityController::class, 'getComments']);
    Route::get('/community/check-shared/{journalId}', [CommunityController::class, 'checkShared']);
});
