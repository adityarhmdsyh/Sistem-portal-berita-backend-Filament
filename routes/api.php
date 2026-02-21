<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\CommentReportController;

Route::prefix('v1')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | AUTH (PUBLIC)
    |--------------------------------------------------------------------------
    */
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);

    /*
    |--------------------------------------------------------------------------
    | PUBLIC DATA (READ ONLY)
    |--------------------------------------------------------------------------
    */
    Route::get('/posts', [PostController::class, 'index']);
    Route::get('/posts/{id}', [PostController::class, 'show']);

    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{id}', [CategoryController::class, 'show']);
    Route::get('/categories/{id}/posts', [CategoryController::class, 'postsByCategory']);

    Route::get('/comments', [CommentController::class, 'index']);
    Route::get('/comments/{id}', [CommentController::class, 'show']);

    /*
    |--------------------------------------------------------------------------
    | PROTECTED (AUTH REQUIRED)
    |--------------------------------------------------------------------------
    */
    Route::middleware('auth:sanctum')->group(function () {

        //PROFILE LOGIN
        Route::get('/auth/me', [AuthController::class, 'me']);

        // AUTH
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        // POSTS
        Route::post('/posts', [PostController::class, 'store']);
        Route::patch('/posts/{id}', [PostController::class, 'update']);
        Route::delete('/posts/{id}', [PostController::class, 'destroy']);

        // CATEGORIES
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::patch('/categories/{id}', [CategoryController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

        // BOOKMARKS
        Route::get('/bookmarks', [BookmarkController::class, 'index']);
        Route::post('/bookmarks', [BookmarkController::class, 'store']);
        Route::delete('/bookmarks/{id}', [BookmarkController::class, 'destroy']);

        // COMMENTS
        Route::post('/comments', [CommentController::class, 'store']);
        Route::patch('/comments/{id}', [CommentController::class, 'update']);
        Route::delete('/comments/{id}', [CommentController::class, 'destroy']);

        // LIKES
        Route::post('/likes', [LikeController::class, 'store']);
        Route::delete('/likes/{id}', [LikeController::class, 'destroy']);

        // COMMENT REPORTS
        Route::get('/comment-reports', [CommentReportController::class, 'index']);
        Route::post('/comment-reports', [CommentReportController::class, 'store']);
        Route::patch('/comment-reports/{id}', [CommentReportController::class, 'update']);
        Route::delete('/comment-reports/{id}', [CommentReportController::class, 'destroy']);
    });
});
