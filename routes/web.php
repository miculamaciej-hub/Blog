<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/create', fn() => redirect('/admin'))->name('posts.create');
Route::get('/posts/{slug}', [PostController::class, 'show'])->name('posts.show');
Route::post('/posts/{slug}/comments', [PostController::class, 'storeComment'])->name('posts.comments.store');
Route::post('/posts/{slug}/like', [PostController::class, 'like'])->name('posts.like');