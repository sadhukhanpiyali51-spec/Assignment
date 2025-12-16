<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\CommentController as CommentsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\DashboardController as PartialDashboardController;

// Public home -> posts index
Route::get('/', [PostController::class, 'index'])->name('home');

// Auth routes (Breeze / Jetstream generated)
require __DIR__ . '/auth.php';

// Dashboard (example)
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
// Dashboard (controller based)
Route::get('/dashboard', [PartialDashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


// Profile routes (authenticated)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('posts/create', [PostController::class,'create'])->name('posts.create');
    Route::post('posts', [PostController::class,'store'])->name('posts.store');
});

// Public
// Route::get('/', [PostController::class,'index'])->name('home');
Route::get('posts', [PostController::class,'index'])->name('posts.index');
Route::get('posts/{post}', [PostController::class,'show'])->name('posts.show');

// // Post + comment routes (resource)
// Route::resource('posts', PostController::class);
// Public
Route::get('/', [PostController::class,'index'])->name('home');
Route::get('posts', [PostController::class,'index'])->name('posts.index');
Route::get('posts/{post}', [PostController::class,'show'])->name('posts.show');

Route::post('posts/{post}/comments', [CommentsController::class, 'store'])->name('posts.comments.store');
Route::resource('comments', CommentsController::class)->only(['edit', 'update', 'destroy']);

// Auth-protected: create/edit/delete for authenticated users (subject to policy)
Route::middleware('auth')->group(function () {
    Route::get('posts/create', [PostController::class,'create'])->name('posts.create');
    Route::post('posts', [PostController::class,'store'])->name('posts.store');
    Route::get('posts/mine', [PostController::class,'myPosts'])->name('posts.mine');
    Route::get('posts/{post}/edit', [PostController::class,'edit'])->name('posts.edit');
    Route::put('posts/{post}', [PostController::class,'update'])->name('posts.update');
    Route::delete('posts/{post}', [PostController::class,'destroy'])->name('posts.destroy');
});

// Admin group — single consolidated group for admin resources
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Admin resource controllers
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    // Route::resource('posts', App\Http\Controllers\Admin\PostController::class);
    // instead of Route::resource('posts', Admin\PostController::class);
    Route::resource('posts', App\Http\Controllers\Admin\PostController::class)->except(['show']);

    Route::resource('roles', App\Http\Controllers\Admin\RoleController::class);

    // Trashed posts routes (admin)
    Route::get('posts/trashed', [App\Http\Controllers\Admin\PostController::class, 'trashed'])
        ->name('posts.trashed');

    Route::post('posts/{id}/restore', [App\Http\Controllers\Admin\PostController::class, 'restore'])
        ->name('posts.restore');

    Route::delete('posts/{id}/force-delete', [App\Http\Controllers\Admin\PostController::class, 'forceDelete'])
        ->name('posts.forceDelete');

    // admin comment management (index, destroy)
    Route::get('comments', [App\Http\Controllers\Admin\CommentController::class, 'index'])->name('comments.index');
    Route::delete('comments/{comment}', [App\Http\Controllers\Admin\CommentController::class, 'destroy'])->name('comments.destroy');

});

Route::get('login/{provider}', [SocialAuthController::class, 'redirectToProvider'])->name('login.provider');
Route::get('login/{provider}/callback', [SocialAuthController::class, 'handleProviderCallback']);