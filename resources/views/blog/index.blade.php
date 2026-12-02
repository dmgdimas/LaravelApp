@extends('layouts.app')

@section('title', 'Блог')

@section('content')
    @php($latest = $latest ?? collect())

    <h1 class="mb-4">Последние публикации</h1>

    @forelse($posts as $post)
        <article class="card mb-3 shadow-sm">
            <div class="card-body">
                <h2 class="h4 mb-1">
                    <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none">
                        {{ $post->title }}
                    </a>
                </h2>

                <p class="text-muted small mb-2">
                    {{ $post->published_at?->format('d.m.Y H:i') }}
                    · комментариев: {{ $post->comments_count }}
                </p>

                <p class="mb-2">
                    {{ $post->excerpt ?? Str::limit(strip_tags($post->body), 200) }}
                </p>

                <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-sm btn-outline-primary">
                    Читать
                </a>
            </div>
        </article>
    @empty
        <div class="alert alert-info">
            Пока нет опубликованных постов.
            <a href="{{ route('admin.posts.create') }}" class="alert-link">Создать первый</a>.
        </div>
    @endforelse

    {{ $posts->links('pagination::bootstrap-5') }}

    <hr class="my-4">

    <h5>
        Свежие публикации
        <span class="text-muted small fw-normal">(кеш 60 сек)</span>
    </h5>

    @if($latest->isNotEmpty())
        <ul class="mb-0">
            @foreach($latest as $item)
                <li>
                    <a href="{{ route('blog.show', $item->slug) }}">{{ $item->title }}</a>
                    <span class="text-muted small">— {{ $item->published_at?->format('d.m.Y') }}</span>
                </li>
            @endforeach
        </ul>
    @else
        <p class="text-muted mb-0">Свежих публикаций нет.</p>
    @endif
@endsection