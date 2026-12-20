<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_read_posts(): void
    {
        $post = Post::factory()->create();

        $this->get('/posts')->assertRedirect('/login');
        $this->get("/posts/{$post->id}")->assertRedirect('/login');
    }

    public function test_users_can_read_posts(): void
    {
        $post = Post::factory()->create();
        $this->actingAs(User::factory()->create());

        $this->get('/posts')->assertOk()->assertSee($post->title);
        $this->get("/posts/{$post->id}")->assertOk()->assertSee($post->title);
    }

    public function test_guests_cannot_create_posts(): void
    {
        $this->post('/posts', ['title' => 'A', 'body' => 'B'])->assertRedirect('/login');
        $this->assertDatabaseCount('posts', 1);
    }

    public function test_author_can_create_update_and_delete(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/posts/create')->assertOk();
        $this->actingAs($user)->post('/posts', ['title' => 'A', 'body' => 'B'])->assertRedirect();
        $post = Post::sole();
        $this->assertSame($user->id, $post->user_id);

        $this->actingAs($user)->get("/posts/{$post->id}/edit")->assertOk();
        $this->actingAs($user)->put("/posts/{$post->id}", ['title' => 'C', 'body' => 'D'])->assertRedirect();
        $this->assertSame('C', $post->fresh()->title);

        $this->actingAs($user)->delete("/posts/{$post->id}")->assertRedirect('/posts');
        $this->assertModelMissing($post);
    }

    public function test_others_cannot_change_a_post(): void
    {
        $post = Post::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($other)->put("/posts/{$post->id}", ['title' => 'X', 'body' => 'Y'])->assertForbidden();
        $this->actingAs($other)->delete("/posts/{$post->id}")->assertForbidden();
    }
}
