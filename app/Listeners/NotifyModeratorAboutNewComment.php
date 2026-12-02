<?php

namespace App\Listeners;

use App\Events\CommentSubmitted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Mail\CommentAwaitingModeration;
use Illuminate\Support\Facades\Mail;

class NotifyModeratorAboutNewComment implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(CommentSubmitted $event): void
    {
        Mail::to(config('blog.moderator_email'))
            ->send(new CommentAwaitingModeration($event->comment->load('commentable')));
    }
}
