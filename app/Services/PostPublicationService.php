<?php

namespace App\Services;

use App\Enums\PostStatus;
use App\Events\PostPublished;
use App\Events\PostUnpublished;
use App\Models\Post;

class PostPublicationService
{
    public function publish(Post $post): Post
    {
        if ($post->status === PostStatus::Published) {
            return $post;
        }

        $post->update([
            'status' => PostStatus::Published,
            'published_at' => $post->published_at?->isPast() ? $post->published_at : now(),
        ]);

        PostPublished::dispatch($post);

        return $post;
    }

    public function unpublish(Post $post): Post
    {
        if ($post->status !== PostStatus::Published) {
            return $post;
        }

        $post->update([
            'status' => PostStatus::Draft,
            'published_at' => null,
        ]);

        PostUnpublished::dispatch($post);

        return $post;
    }

    public function changeStatus(Post $post, PostStatus $status): void
    {
        match ($status) {
            PostStatus::Published => $this->publish($post),
            PostStatus::Draft => $post->status === PostStatus::Published
                ? $this->unpublish($post)
                : $post->update(['status' => PostStatus::Draft]),
            PostStatus::Scheduled => $post->update(['status' => PostStatus::Scheduled]),
        };
    }

    public function publishScheduled(): int
    {
        $count = 0;

        Post::dueForPublication()->chunkById(100, function ($posts) use (&$count) {
            foreach ($posts as $post) {
                $this->publish($post);
                $count++;
            }
        });

        return $count;
    }
}