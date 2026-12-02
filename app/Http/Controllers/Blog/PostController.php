<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Listeners\ClearBlogCache;
use Illuminate\Support\Facades\Cache;


class PostController extends Controller
{
    public function index()
    {
        $posts = Post::published()->orderByDesc('published_at')->paginate(10);

        $latest = Cache::remember(
            ClearBlogCache::LATEST_KEY,
            now()->addSeconds(60),
            fn () => Post::published()->orderByDesc('published_at')->limit(5)->get()
        );

        return view('blog.index', compact('posts', 'latest'));
    }

    public function show(Post $post)
    {
        abort_unless($post->isPublished(), 404);

        $post->load(['approvedComments' => fn ($q) => $q->latest()]);

        return view('blog.show', compact('post'));
    }
}