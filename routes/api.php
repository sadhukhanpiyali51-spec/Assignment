<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\Admin\AdminPostController;

/*
|--------------------------------------------------------------------------
| API Routes (stateless)
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // Public endpoints
    Route::get('posts', [PostController::class, 'index'])->name('api.posts.index');
    Route::get('posts/{post}', [PostController::class, 'show'])->name('api.posts.show');

    // Auth
    Route::post('register', [AuthController::class, 'register'])->name('api.register');
    Route::post('login', [AuthController::class, 'login'])->name('api.login');

    // Optional social login (mobile)
    Route::post('social/{provider}', [AuthController::class, 'socialLogin'])->name('api.social');

    // Protected routes (token)
    Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('api.logout');
        Route::get('me', [UserController::class, 'me'])->name('api.me');
        Route::put('me', [UserController::class, 'update'])->name('api.me.update');

        // Posts
        Route::post('posts', [PostController::class, 'store'])->name('api.posts.store');
        Route::put('posts/{post}', [PostController::class, 'update'])->name('api.posts.update');
        Route::delete('posts/{post}', [PostController::class, 'destroy'])->name('api.posts.destroy');
        Route::get('me/posts', [PostController::class, 'myPosts'])->name('api.posts.mine');

        // Comments
        Route::post('posts/{post}/comments', [CommentController::class, 'store'])->name('api.comments.store');
        Route::put('comments/{comment}', [CommentController::class, 'update'])->name('api.comments.update');
        Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('api.comments.destroy');

        // Admin endpoints
        Route::prefix('admin')->middleware('role:admin')->group(function () {
            Route::get('posts/trashed', [AdminPostController::class, 'trashed']);
            Route::post('posts/{id}/restore', [AdminPostController::class, 'restore']);
            Route::delete('posts/{id}/force-delete', [AdminPostController::class, 'forceDelete']);
        });
    });
});