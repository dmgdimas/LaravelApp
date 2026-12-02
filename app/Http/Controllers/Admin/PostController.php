<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\PostPublicationService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

class PostController extends Controller
{
    public function __construct(private PostPublicationService $publication) {}

    public function index(Request $request)
    {
        $posts = Post::query()
            ->when($request->string('status')->toString(), fn ($q, $s) => $q->where('status', $s))
            ->withCount('comments')
            ->latest()
            ->paginate(15);

        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create', ['post' => new Post()]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatePost($request);

        $post = Post::create([
            'title' => $validated['title'],
            'slug' => Post::generateSlug($validated['title']),
            'excerpt' => $validated['excerpt'] ?? null,
            'body' => $validated['body'],
            'published_at' => $validated['published_at'] ?? null,
            'status' => PostStatus::Draft,
        ]);

        $this->publication->changeStatus($post, PostStatus::from($validated['status']));

        return redirect()->route('admin.posts.index')->with('success', 'Пост создан.');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $this->validatePost($request);

        $post->update([
            'title' => $validated['title'],
            'excerpt' => $validated['excerpt'] ?? null,
            'body' => $validated['body'],
            'published_at' => $validated['published_at'] ?? null,
        ]);

        $this->publication->changeStatus($post, PostStatus::from($validated['status']));

        return redirect()->route('admin.posts.index')->with('success', 'Пост обновлён.');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return back()->with('success', 'Пост удалён в корзину.');
    }

    public function publish(Post $post)
    {
        $this->publication->publish($post);

        return back()->with('success', 'Пост опубликован.');
    }

    public function unpublish(Post $post)
    {
        $this->publication->unpublish($post);

        return back()->with('success', 'Пост снят с публикации.');
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'min:10'],
            'status' => ['required', new Enum(PostStatus::class)],
            'published_at' => ['nullable', 'date', 'required_if:status,scheduled'],
        ], [
            'published_at.required_if' => 'Для отложенной публикации укажите дату и время.',
            'body.min' => 'Текст поста слишком короткий.',
        ]);
    }
}