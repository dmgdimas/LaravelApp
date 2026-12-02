<?php

return [
    'moderator_email' => env('BLOG_MODERATOR_EMAIL', 'moderator@example.com'),

    'subscribers' => array_filter(array_map('trim', explode(',', (string) env('BLOG_SUBSCRIBERS', '')))),
];