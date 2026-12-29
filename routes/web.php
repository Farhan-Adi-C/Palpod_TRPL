<?php

use App\Http\Controllers\AudioPodcastController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewReleaseController;
use App\Http\Controllers\PodcastController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/new-release', [NewReleaseController::class, 'index'])->name('new-release');
Route::get('/podcast', fn () => redirect()->route('new-release'));
Route::get('/podcast/{podcast:slug}', [PodcastController::class, 'show'])->name('podcast.show');
Route::get('/audio-podcast', [AudioPodcastController::class, 'index'])->name('audio-podcast');
Route::get('/audio-podcast/{audioPodcast:slug}', [AudioPodcastController::class, 'show'])->name('audio-podcast.show');
Route::redirect('/audio_podcast', '/audio-podcast', 301);

Route::post('/comments', [CommentController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('comments.store');
