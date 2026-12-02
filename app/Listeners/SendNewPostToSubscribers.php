<?php

namespace App\Listeners;

use App\Events\PostPublished;
use App\Mail\NewPostPublished;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendNewPostToSubscribers implements ShouldQueue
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
    public function handle(PostPublished $event): void
    {
        $subscribers = config('blog.subscribers');

        if (empty($subscribers)) {
            return;
        }

        Mail::to($subscribers)->send(new NewPostPublished($event->post));
    }
}
