<?php

namespace Database\Seeders;

use App\Enums\CommentStatus;
use App\Enums\PostStatus;
use App\Models\Post;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $published = Post::create([
            'title' => 'Опубликованный пост',
            'slug' => Post::generateSlug('Опубликованный пост'),
            'excerpt' => 'Этот пост виден в блоге прямо сейчас.',
            'body' => "Первый абзац опубликованного поста.\nВторой абзац.",
            'status' => PostStatus::Published,
            'published_at' => now()->subDay(),
        ]);

        $published->comments()->create([
            'author_name' => 'Иван',
            'author_email' => 'ivan@example.com',
            'body' => 'Одобренный комментарий — виден всем.',
            'status' => CommentStatus::Approved,
        ]);

        $published->comments()->create([
            'author_name' => 'Спамер',
            'author_email' => 'spam@example.com',
            'body' => 'Этот комментарий ждёт модерации и не виден в блоге.',
            'status' => CommentStatus::Pending,
        ]);

        $published->comments_count = $published->approvedComments()->count();
        $published->save();

        Post::create([
            'title' => 'Пост с отложенной публикацией',
            'slug' => Post::generateSlug('Пост с отложенной публикацией'),
            'body' => 'Опубликуется автоматически планировщиком через 2 минуты.',
            'status' => PostStatus::Scheduled,
            'published_at' => now()->addMinutes(2),
        ]);

        Post::create([
            'title' => 'Черновик',
            'slug' => Post::generateSlug('Черновик'),
            'body' => 'Никто не видит этот пост в публичном блоге.',
            'status' => PostStatus::Draft,
        ]);
    }
}