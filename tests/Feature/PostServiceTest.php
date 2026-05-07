<?php

namespace Tests\Feature;

use App\Mail\NewPostMail;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

class PostServiceTest extends TestCase
{
//    use DatabaseTransactions;

    public function test_post_is_created_successfully()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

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

    public function test_notification_sent_when_post_created()
    {
        Mail::fake();

        $user = User::factory()->create();
        $this->actingAs($user);

        $service = app(PostService::class);

        $data = [
            'title' => 'Notification Test',
            'content' => 'Notification Content',
        ];

        $service->createPost($data);

        Mail::assertSent(NewPostMail::class, function (NewPostMail $mail) {
            return $mail->hasTo('gorzakaryan89@gmail.com')
                && $mail->post->title === 'Notification Test';
        });
    }
}
