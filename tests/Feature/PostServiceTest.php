<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PostServiceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_post_is_created_successfully()
    {
        $service = app(PostService::class);

        $data = [
            'title' => 'Test Post',
            'content' => 'Test Content',
        ];

        $post = $service->createPost($data);

        $this->assertDatabaseHas('posts', [
            'title' => 'Test Post',
            'content' => 'Test Content',
        ]);
    }
}
