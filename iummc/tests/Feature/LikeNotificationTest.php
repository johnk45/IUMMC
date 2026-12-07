<?php

namespace Tests\Feature;

use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LikeNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_liking_a_post_updates_its_count_and_notifies_its_author(): void
    {
        $author = User::factory()->create();
        $liker = User::factory()->create();
        $post = Post::create([
            'user_id' => $author->id,
            'body' => 'A post to like',
        ]);

        $this->actingAs($liker)
            ->postJson(route('posts.like', $post))
            ->assertOk()
            ->assertJson([
                'liked' => true,
                'count' => 1,
            ]);

        $this->assertDatabaseHas('likes', [
            'user_id' => $liker->id,
            'likeable_type' => Post::class,
            'likeable_id' => $post->id,
        ]);
        $this->assertSame(1, $post->fresh()->likes_count);

        $this->actingAs($author)
            ->getJson(route('notifications.dropdown'))
            ->assertOk()
            ->assertJsonPath('unread_count', 1)
            ->assertJsonPath('items.0.url', route('dashboard') . '#post-' . $post->id);

        $notification = $author->notifications()->firstOrFail();

        $this->actingAs($author)
            ->postJson(route('notifications.read', $notification->id))
            ->assertOk()
            ->assertJsonPath('unread_count', 0);
    }

    public function test_unliking_a_post_removes_the_like_and_recalculates_its_count(): void
    {
        $author = User::factory()->create();
        $liker = User::factory()->create();
        $post = Post::create([
            'user_id' => $author->id,
            'body' => 'A post to unlike',
            'likes_count' => 7,
        ]);
        Like::create([
            'user_id' => $liker->id,
            'likeable_type' => Post::class,
            'likeable_id' => $post->id,
            'reaction_type' => 'like',
        ]);

        $this->actingAs($liker)
            ->postJson(route('posts.like', $post))
            ->assertOk()
            ->assertJson([
                'liked' => false,
                'count' => 0,
            ]);

        $this->assertDatabaseMissing('likes', [
            'user_id' => $liker->id,
            'likeable_type' => Post::class,
            'likeable_id' => $post->id,
        ]);
        $this->assertSame(0, $post->fresh()->likes_count);
    }
}
