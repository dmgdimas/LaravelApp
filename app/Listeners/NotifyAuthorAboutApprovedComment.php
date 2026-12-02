<?php

namespace App\Listeners;

use App\Events\CommentApproved;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Mail\CommentApprovedMail;
use Illuminate\Support\Facades\Mail;

class NotifyAuthorAboutApprovedComment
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
    public function handle(CommentApproved $event): void
    {
        Mail::to($event->comment->author_email)
            ->send(new CommentApprovedMail($event->comment->load('commentable')));
    }
}
