<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CommentStatus;
use App\Events\CommentApproved;
use App\Events\CommentRejected;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentModerationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status')->toString() ?: CommentStatus::Pending->value;

        $comments = Comment::query()
            ->where('status', $status)
            ->where('commentable_type', \App\Models\Post::class)
            ->with('commentable')
            ->latest()
            ->paginate(20);

        $pendingCount = Comment::pending()->count();

        return view('admin.comments.index', compact('comments', 'status', 'pendingCount'));
    }

    public function approve(Comment $comment)
    {
        $comment->update(['status' => CommentStatus::Approved]);

        CommentApproved::dispatch($comment);

        return back()->with('success', 'Комментарий одобрен и опубликован.');
    }

    public function reject(Comment $comment)
    {
        $comment->update(['status' => CommentStatus::Rejected]);

        CommentRejected::dispatch($comment);

        return back()->with('success', 'Комментарий отклонён.');
    }
}