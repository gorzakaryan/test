<?php

namespace App\Services;

use App\Models\Post;
use App\Events\PostCreated;
use Illuminate\Support\Facades\DB;

class PostService
{
    public function createPost(array $data): Post
    {
        return DB::transaction(function () use ($data) {

            $post = Post::create([
                'user_id' => auth()->id(),
                'title' => $data['title'],
                'content' => $data['content'],
                'is_published' => $data['is_published'] ?? false,
            ]);

            event(new PostCreated($post));

            return $post;
        });
    }
}
