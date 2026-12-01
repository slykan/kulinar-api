<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookmarkController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\RatingController;
use App\Http\Controllers\Api\StatsController;
use Illuminate\Support\Facades\Route;

// Auth - javne rute
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/auth/google', [AuthController::class, 'googleRedirect']);
// /api/auth/google/callback je u routes/web.php (treba sesiju za web prijavu); stari state=mobile/web ide ovamo.

// Stats - javna ruta
Route::get('/stats', [StatsController::class, 'index']);

// Posts - javne rute (čitanje)
Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/{slug}', [PostController::class, 'show']);

// Zaštićene rute
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/me', [AuthController::class, 'updateProfile']);
    Route::delete('/me', [AuthController::class, 'deleteAccount']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/posts', [PostController::class, 'store']);
    Route::put('/posts/{post}', [PostController::class, 'update']);
    Route::delete('/posts/{post}', [PostController::class, 'destroy']);
    Route::get('/my-posts', [PostController::class, 'myPosts']);
    Route::post('/posts/{post}/bookmark', [BookmarkController::class, 'toggle']);
    Route::post('/posts/{post}/rate', [RatingController::class, 'rate']);
    Route::get('/bookmarks', [BookmarkController::class, 'index']);
});
