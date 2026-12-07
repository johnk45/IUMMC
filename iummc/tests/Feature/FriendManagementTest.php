<?php

namespace Tests\Feature;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class FriendManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_friends_hub_separates_suggestions_friends_and_incoming_requests(): void
    {
        $viewer = User::factory()->create();
        $requester = User::factory()->create();
        $following = User::factory()->create();
        $friend = User::factory()->create();
        $suggestion = User::factory()->create();

        Follow::create(['follower_id' => $requester->id, 'following_id' => $viewer->id]);
        Follow::create(['follower_id' => $viewer->id, 'following_id' => $following->id]);
        Follow::create(['follower_id' => $viewer->id, 'following_id' => $friend->id]);
        Follow::create(['follower_id' => $friend->id, 'following_id' => $viewer->id]);

        $response = $this->actingAs($viewer)->getJson('/friends/hub');

        $response->assertOk()
            ->assertJsonPath('requests.0.id', $requester->id)
            ->assertJsonPath('friends.0.id', $friend->id)
            ->assertJsonPath('suggestions.0.id', $suggestion->id);
    }

    public function test_incoming_friend_request_can_be_deleted(): void
    {
        $viewer = User::factory()->create(['followers_count' => 1]);
        $requester = User::factory()->create(['following_count' => 1]);
        Follow::create(['follower_id' => $requester->id, 'following_id' => $viewer->id]);

        $this->actingAs($viewer)
            ->deleteJson("/u/{$requester->id}/follow-request")
            ->assertOk()
            ->assertJson(['deleted' => true]);

        $this->assertDatabaseMissing('follows', [
            'follower_id' => $requester->id,
            'following_id' => $viewer->id,
        ]);
        $this->assertSame(0, $viewer->fresh()->followers_count);
        $this->assertSame(0, $requester->fresh()->following_count);
    }

    public function test_confirming_a_friend_request_creates_a_mutual_friendship(): void
    {
        Notification::fake();
        $viewer = User::factory()->create(['followers_count' => 1]);
        $requester = User::factory()->create(['following_count' => 1]);
        Follow::create(['follower_id' => $requester->id, 'following_id' => $viewer->id]);

        $this->actingAs($viewer)
            ->postJson("/u/{$requester->id}/follow")
            ->assertOk()
            ->assertJson(['following' => true]);

        $this->assertDatabaseHas('follows', [
            'follower_id' => $viewer->id,
            'following_id' => $requester->id,
        ]);
        $this->assertSame(1, $viewer->fresh()->friends_count);
        $this->assertSame(1, $requester->fresh()->friends_count);
    }
}
