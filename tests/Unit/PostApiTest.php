<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PostApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_creation()
    {
        $data = ['title' => 'Test Post', 'body' => 'Test content'];

        $response = $this->postJson('/api/posts', $data);

        $response->assertStatus(201)
                 ->assertJsonFragment($data);

        $this->assertDatabaseHas('posts', $data);
    }

    public function test_post_list()
    {
        Post::factory()->count(3)->create();

        $response = $this->getJson('/api/posts');
        $response->assertStatus(200)->assertJsonCount(3);
    }
}
