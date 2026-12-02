<?php

use App\Http\Controllers\Admin\CommentModerationController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Blog\CommentController as BlogCommentController;
use App\Http\Controllers\Blog\PostController as BlogPostController;
use App\Http\Controllers\DataController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('blog.index'));

Route::get('/blog', [BlogPostController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogPostController::class, 'show'])->name('blog.show');
Route::post('/blog/{post:slug}/comments', [BlogCommentController::class, 'store'])
    ->name('blog.comments.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::patch('posts/{post}/publish', [AdminPostController::class, 'publish'])->name('posts.publish');
    Route::patch('posts/{post}/unpublish', [AdminPostController::class, 'unpublish'])->name('posts.unpublish');
    Route::resource('posts', AdminPostController::class)->except(['show']);

    Route::get('comments', [CommentModerationController::class, 'index'])->name('comments.index');
    Route::patch('comments/{comment}/approve', [CommentModerationController::class, 'approve'])->name('comments.approve');
    Route::patch('comments/{comment}/reject', [CommentModerationController::class, 'reject'])->name('comments.reject');
});

Route::get('/form', [DataController::class, 'showForm'])->name('form.show');
Route::post('/form', [DataController::class, 'saveData'])->name('form.submit');
Route::get('/data', [DataController::class, 'showData'])->name('data.index');