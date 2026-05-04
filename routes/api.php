<?php

use Illuminate\Support\Facades\Route;

Route::middleware(\App\Http\Middleware\Cors::class)->group(function () {
    Route::post('auth/register', [\App\Http\Controllers\Api\AuthApiController::class, 'register']);
    Route::post('auth/login', [\App\Http\Controllers\Api\AuthApiController::class, 'login']);
});

// Public read-only endpoints for SPA (with CORS) — delegate to API controllers
Route::middleware(\App\Http\Middleware\Cors::class)->group(function () {
    Route::get('mentors', [\App\Http\Controllers\Api\MentorApiController::class, 'index']);
    Route::get('mentors/{mentor}', [\App\Http\Controllers\Api\MentorApiController::class, 'show']);

    Route::get('jobs', [\App\Http\Controllers\Api\JobApiController::class, 'index']);
    Route::get('jobs/{job}', [\App\Http\Controllers\Api\JobApiController::class, 'show']);

    Route::get('webinars', [\App\Http\Controllers\Api\WebinarApiController::class, 'index']);
    Route::get('webinars/{webinar}', [\App\Http\Controllers\Api\WebinarApiController::class, 'show']);

    Route::get('career-paths', [\App\Http\Controllers\Api\CareerPathApiController::class, 'index']);
    Route::get('career-paths/{careerPath}', [\App\Http\Controllers\Api\CareerPathApiController::class, 'show']);

    Route::get('forum-threads', [\App\Http\Controllers\Api\ForumThreadApiController::class, 'index']);
    Route::get('forum-threads/{forumThread}', [\App\Http\Controllers\Api\ForumThreadApiController::class, 'show']);
});

// Protected write endpoints (require authentication)
Route::middleware(['auth:sanctum', \App\Http\Middleware\Cors::class])->group(function () {
    Route::get('auth/me', [\App\Http\Controllers\Api\AuthApiController::class, 'me']);
    Route::post('auth/logout', [\App\Http\Controllers\Api\AuthApiController::class, 'logout']);

    Route::post('jobs', [\App\Http\Controllers\Api\JobApiController::class, 'store']);
    Route::put('jobs/{job}', [\App\Http\Controllers\Api\JobApiController::class, 'update']);
    Route::delete('jobs/{job}', [\App\Http\Controllers\Api\JobApiController::class, 'destroy']);

    Route::post('mentors', [\App\Http\Controllers\Api\MentorApiController::class, 'store']);
    Route::post('webinars', [\App\Http\Controllers\Api\WebinarApiController::class, 'store']);
    Route::delete('webinars/{webinar}', [\App\Http\Controllers\Api\WebinarApiController::class, 'destroy']);
    Route::post('career-paths', [\App\Http\Controllers\Api\CareerPathApiController::class, 'store']);
    Route::post('forum-threads', [\App\Http\Controllers\Api\ForumThreadApiController::class, 'store']);
});
