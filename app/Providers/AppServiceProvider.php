<?php

namespace App\Providers;

use App\Events\CommentApproved;
use App\Events\CommentRejected;
use App\Events\PostPublished;
use App\Events\PostUnpublished;
use App\Listeners\ClearBlogCache;
use App\Listeners\SyncPostCommentsCount;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(PostPublished::class, [ClearBlogCache::class, 'handlePublished']);
        Event::listen(PostUnpublished::class, [ClearBlogCache::class, 'handleUnpublished']);

        Event::listen(CommentApproved::class, [SyncPostCommentsCount::class, 'handleApproved']);
        Event::listen(CommentRejected::class, [SyncPostCommentsCount::class, 'handleRejected']);
    }
}