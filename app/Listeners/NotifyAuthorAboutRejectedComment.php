<?php

namespace App\Listeners;

use App\Events\CommentRejected;
use App\Mail\CommentRejectedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class NotifyAuthorAboutRejectedComment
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
    public function handle(CommentRejected $event): void
    {
        Mail::to($event->comment->author_email)
            ->send(new CommentRejectedMail($event->comment->load('commentable')));
    }
}
