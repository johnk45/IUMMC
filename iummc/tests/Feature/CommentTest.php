<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_post_a_comment_and_load_it_with_its_count(): void
    {
        $author = User::factory()->create();
        $commenter = User::factory()->create();
        $post = Post::create([
            'user_id' => $author->id,
            'body' => 'A post to comment on',
        ]);

        $this->actingAs($commenter)
            ->postJson(route('comments.store', $post), ['body' => 'A useful comment'])
            ->assertCreated()
            ->assertJsonPath('comment.body', 'A useful comment')
            ->assertJsonPath('count', 1);

        $this->assertSame(1, $post->fresh()->comments_count);

        $this->actingAs($author)
            ->getJson(route('comments.index', $post))
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('comments.0.body', 'A useful comment');
    }

    public function test_replies_are_saved_and_deleting_a_thread_updates_the_count(): void
    {
        $author = User::factory()->create();
        $replyAuthor = User::factory()->create();
        $post = Post::create([
            'user_id' => $author->id,
            'body' => 'A post with a comment thread',
        ]);
        $parent = Comment::create([
            'post_id' => $post->id,
            'user_id' => $author->id,
            'body' => 'Parent comment',
            'status' => 'published',
        ]);
        $post->increment('comments_count');

        $this->actingAs($replyAuthor)
            ->postJson(route('comments.store', $post), [
                'body' => 'A reply',
                'parent_id' => $parent->id,
            ])
            ->assertCreated()
            ->assertJsonPath('comment.parent_id', $parent->id)
            ->assertJsonPath('count', 2);

        $this->actingAs($author)
            ->getJson(route('comments.index', $post))
            ->assertOk()
            ->assertJsonPath('comments.0.replies.0.body', 'A reply');

        $this->actingAs($author)
            ->deleteJson(route('comments.destroy', $parent))
            ->assertOk()
            ->assertJsonPath('deleted', true)
            ->assertJsonPath('count', 0);

        $this->assertSame(0, $post->fresh()->comments_count);
        $this->assertSoftDeleted('comments', ['id' => $parent->id]);
        $this->assertSoftDeleted('comments', [
            'post_id' => $post->id,
            'body' => 'A reply',
        ]);
    }
}
