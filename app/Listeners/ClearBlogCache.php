<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Events\PostPublished;
use App\Events\PostUnpublished;
use Illuminate\Support\Facades\Cache;

class ClearBlogCache
{
    public const LATEST_KEY = 'blog:latest';

     public function handlePublished(PostPublished $event): void
    {
        $this->flush();
    }

    public function handleUnpublished(PostUnpublished $event): void
    {
        $this->flush();
    }

    private function flush(): void
    {
        Cache::forget(self::LATEST_KEY);
    }
}
