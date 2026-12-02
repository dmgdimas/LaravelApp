{{-- edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Редактирование поста')
@section('content')
    <h1 class="mb-4">Редактирование: {{ $post->title }}</h1>
    <form action="{{ route('admin.posts.update', $post) }}" method="POST">
        @method('PUT')
        @include('admin.posts._form')
    </form>
@endsection