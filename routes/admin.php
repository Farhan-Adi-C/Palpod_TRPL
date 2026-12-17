<?php

use App\Http\Controllers\Admin\AudioPodcastController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PodcastController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::resource('podcasts', PodcastController::class)->except(['show']);
    Route::resource('audio-podcasts', AudioPodcastController::class)->except(['show']);

    Route::prefix('comments')->name('comments.')->group(function (): void {
        Route::get('/', [CommentController::class, 'index'])->name('index');
        Route::patch('/{comment}/approve', [CommentController::class, 'approve'])->name('approve');
        Route::patch('/{comment}/reject', [CommentController::class, 'reject'])->name('reject');
        Route::delete('/{comment}', [CommentController::class, 'destroy'])->name('destroy');
    });

    Route::resource('users', UserController::class)->except(['show']);
});
