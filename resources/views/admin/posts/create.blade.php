{{-- create.blade.php --}}
@extends('layouts.app')
@section('title', 'Новый пост')
@section('content')
    <h1 class="mb-4">Новый пост</h1>
    <form action="{{ route('admin.posts.store') }}" method="POST">
        @include('admin.posts._form')
    </form>
@endsection