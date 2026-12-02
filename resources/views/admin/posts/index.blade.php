@extends('layouts.app')
@section('title', 'Управление постами')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Посты</h1>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">+ Новый пост</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>Заголовок</th><th>Статус</th><th>Дата публикации</th>
                <th>Комм.</th><th class="text-end">Действия</th>
            </tr>
        </thead>
        <tbody>
        @forelse($posts as $post)
            <tr>
                <td>{{ $post->title }}</td>
                <td><span class="badge bg-{{ $post->status->badge() }}">{{ $post->status->label() }}</span></td>
                <td>{{ $post->published_at?->format('d.m.Y H:i') ?? '—' }}</td>
                <td>{{ $post->comments_count }}</td>
                <td class="text-end text-nowrap">
                    @if ($post->status !== \App\Enums\PostStatus::Published)
                        <form action="{{ route('admin.posts.publish', $post) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-success">Опубликовать</button>
                        </form>
                    @else
                        <form action="{{ route('admin.posts.unpublish', $post) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-warning">Снять</button>
                        </form>
                    @endif

                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-outline-secondary">Изм.</a>

                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Удалить пост?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Удал.</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">Постов нет</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $posts->links() }}
@endsection