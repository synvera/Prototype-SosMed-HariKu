<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PostInteractionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('home')
        : view('auth.welcome');
})->name('welcome');

// Rute khusus pengguna yang belum login (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    Route::get('/forgot-password', [PasswordResetController::class, 'createForgotForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'createResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

// Rute pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', LogoutController::class)->name('logout');

    // Onboarding hanya untuk pengguna baru yang belum menyelesaikannya
    Route::get('/onboarding', [OnboardingController::class, 'show'])->name('onboarding.show');
    Route::post('/onboarding', [OnboardingController::class, 'complete'])->name('onboarding.complete');

    // Area utama yang mewajibkan onboarding selesai
    Route::middleware('onboarded')->group(function () {
        Route::get('/home', [HomeController::class, 'index'])->name('home');
        Route::get('/search', [SearchController::class, 'index'])->name('search.index');

        // Manajemen Profil
        Route::get('/settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/settings/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/profile/{user:username}', [ProfileController::class, 'show'])->name('profile.show');

        // Sistem Follow & Unfollow
        Route::post('/users/{user:username}/follow', [FollowController::class, 'store'])->name('users.follow');
        Route::delete('/users/{user:username}/follow', [FollowController::class, 'destroy'])->name('users.unfollow');
        Route::get('/profile/{user:username}/followers', [FollowController::class, 'followers'])->name('profile.followers');
        Route::get('/profile/{user:username}/following', [FollowController::class, 'following'])->name('profile.following');

        // Sistem Postingan & Media
        Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
        Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
        Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
        Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
        Route::patch('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
        Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
        Route::get('/posts/{post}/media/{media}/download', [PostController::class, 'downloadMedia'])->name('posts.media.download');

        // Sistem Like & Save Terpisah
        Route::post('/posts/{post}/like', [PostInteractionController::class, 'storeLike'])->name('posts.like');
        Route::delete('/posts/{post}/like', [PostInteractionController::class, 'destroyLike'])->name('posts.unlike');
        Route::post('/posts/{post}/save', [PostInteractionController::class, 'storeSave'])->name('posts.save');
        Route::delete('/posts/{post}/save', [PostInteractionController::class, 'destroySave'])->name('posts.unsave');

        // Sistem Komentar, Reply & Like Komentar
        Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('posts.comments.store');
        Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
        Route::post('/comments/{comment}/like', [CommentController::class, 'storeLike'])->name('comments.like');
        Route::delete('/comments/{comment}/like', [CommentController::class, 'destroyLike'])->name('comments.unlike');
    });
});
