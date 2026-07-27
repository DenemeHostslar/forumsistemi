<?php

use App\Http\Controllers\ForumController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ForumController::class, 'index'])->name('home');
Route::get('/f/{forum:slug}', [ForumController::class, 'forum'])->name('forums.show');
Route::get('/t/{topic:slug}', [ForumController::class, 'topic'])->name('topics.show');
Route::view('/manifest.webmanifest', 'pwa.manifest')->name('pwa.manifest');
