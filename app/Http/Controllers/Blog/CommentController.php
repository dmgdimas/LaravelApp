<?php

namespace App\Http\Controllers\Blog;

use App\Enums\CommentStatus;
use App\Events\CommentSubmitted;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        abort_unless($post->isPublished(), 403, 'Комментирование доступно только для опубликованных постов.');

        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:100'],
            'author_email' => ['required', 'email', 'max:150'],
            'body' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'author_name.required' => 'Укажите имя.',
            'author_email.email' => 'Некорректный e-mail.',
            'body.min' => 'Комментарий должен содержать минимум 5 символов.',
        ]);

        $comment = $post->comments()->create([
            ...$validated,
            'status' => CommentStatus::Pending,
        ]);

        CommentSubmitted::dispatch($comment);

        return back()->with('success', 'Комментарий отправлен и появится после проверки модератором.');
    }
}