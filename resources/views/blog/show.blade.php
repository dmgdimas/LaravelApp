@extends('layouts.app')
@section('title', $post->title)

@section('content')
    <a href="{{ route('blog.index') }}" class="btn btn-link px-0">&larr; Ко всем постам</a>

    <article class="mb-5">
        <h1>{{ $post->title }}</h1>
        <p class="text-muted">{{ $post->published_at->format('d.m.Y H:i') }}</p>
        <div>{!! nl2br(e($post->body)) !!}</div>
    </article>

    <hr>

    <h3 class="mb-3">Комментарии ({{ $post->approvedComments->count() }})</h3>

    @forelse($post->approvedComments as $comment)
        <div class="card mb-2">
            <div class="card-body py-2">
                <strong>{{ $comment->author_name }}</strong>
                <span class="text-muted small">{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                <p class="mb-0 mt-1">{{ $comment->body }}</p>
            </div>
        </div>
    @empty
        <p class="text-muted">Комментариев пока нет. Будьте первым!</p>
    @endforelse

    @if (session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    <form action="{{ route('blog.comments.store', $post) }}" method="POST" class="mt-4">
        @csrf
        <h4>Оставить комментарий</h4>
        <p class="text-muted small">Комментарий появится после проверки модератором.</p>

        <div class="row">
            <div class="col-md-6 mb-3">
                <input type="text" name="author_name" value="{{ old('author_name') }}"
                       class="form-control @error('author_name') is-invalid @enderror" placeholder="Ваше имя">
                @error('author_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <input type="email" name="author_email" value="{{ old('author_email') }}"
                       class="form-control @error('author_email') is-invalid @enderror" placeholder="E-mail">
                @error('author_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-3">
            <textarea name="body" rows="4" class="form-control @error('body') is-invalid @enderror"
                      placeholder="Текст комментария">{{ old('body') }}</textarea>
            @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button class="btn btn-primary">Отправить на модерацию</button>
    </form>
@endsection