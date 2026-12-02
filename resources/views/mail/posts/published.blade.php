<x-mail::message>
# {{ $post->title }}

{{ $post->excerpt ?? Str::limit(strip_tags($post->body), 150) }}

<x-mail::button :url="route('blog.show', $post)">
Read Post
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
