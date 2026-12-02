<?php

namespace App\Console\Commands;

use App\Services\PostPublicationService;
use Illuminate\Console\Command;

class PublishScheduledPosts extends Command
{
    protected $signature = 'posts:publish-scheduled';

    protected $description = 'Публикует посты, у которых наступило время публикации';

    public function handle(PostPublicationService $service): int
    {
        $count = $service->publishScheduled();

        $count > 0
            ? $this->info("Опубликовано постов: {$count}")
            : $this->comment('Нет постов, готовых к публикации.');

        return self::SUCCESS;
    }
}