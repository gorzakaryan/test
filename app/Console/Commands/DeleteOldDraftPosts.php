<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Post;

class DeleteOldDraftPosts extends Command
{
    protected $signature = 'posts:cleanup';

    protected $description = 'Delete old draft posts';

    public function handle()
    {
        Post::where('is_published', false)
//            ->where('created_at', '<', now()->subDays(30))
            ->delete();

        $this->info('Old draft posts deleted.');
    }
}
