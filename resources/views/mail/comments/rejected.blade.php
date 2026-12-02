<x-mail::message>
# Comment is rejected

Hello, {{ $comment->author_name }}!

Your comment to post "{{ $comment->commentable?->title }}" was rejected by moderator.

<x-mail::button :url="route('blog.show', $comment->commentable)">
View
</x-mail::button>
</x-mail::message>
