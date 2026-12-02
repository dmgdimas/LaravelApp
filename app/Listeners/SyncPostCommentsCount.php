<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Events\CommentApproved;
use App\Events\CommentRejected;
use App\Models\Comment;
use App\Models\Post;

class SyncPostCommentsCount
{
    public function handleApproved(CommentApproved $event): void
    {
        $this->sync($event->comment);
    }

    public function handleRejected(CommentRejected $event): void
    {
        $this->sync($event->comment);
    }

    private function sync(Comment $comment): void
    {
        if ($comment->commentable_type !== Post::class) {
            return;
        }
    
        $post = Post::find($comment->commentable_id);
    
        if ($post) {
            $post->comments_count = $post->approvedComments()->count();
            $post->save();
        }
    }
}
