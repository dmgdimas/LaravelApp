<x-mail::message>
# New comment on moderation

**Author:** {{ $comment->author_name }} ({{ $comment->author_email }})
**Post:** {{ $comment->commentable?->title }}

{{ $comment->body }}

<x-mail::button :url="route('admin.comments.index')">
Open moderation queue
</x-mail::button>
</x-mail::message>
