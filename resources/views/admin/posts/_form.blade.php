@csrf

<div class="mb-3">
    <label class="form-label">Заголовок</label>
    <input type="text" name="title" value="{{ old('title', $post->title) }}"
           class="form-control @error('title') is-invalid @enderror">
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">Краткое описание</label>
    <textarea name="excerpt" rows="2" class="form-control">{{ old('excerpt', $post->excerpt) }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Текст поста</label>
    <textarea name="body" rows="10" class="form-control @error('body') is-invalid @enderror">{{ old('body', $post->body) }}</textarea>
    @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Статус</label>
        <select name="status" class="form-select">
            @foreach(\App\Enums\PostStatus::cases() as $case)
                <option value="{{ $case->value }}"
                    @selected(old('status', $post->status?->value ?? 'draft') === $case->value)>
                    {{ $case->label() }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Дата публикации (для отложенной)</label>
        <input type="datetime-local" name="published_at"
               value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
               class="form-control @error('published_at') is-invalid @enderror">
        @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<button class="btn btn-primary">Сохранить</button>
<a href="{{ route('admin.posts.index') }}" class="btn btn-link">Отмена</a>