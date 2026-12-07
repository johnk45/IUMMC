<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrayerRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_send_a_private_prayer_request_to_another_member(): void
    {
        $sender = User::factory()->create(['full_name' => 'Prayer Sender']);
        $receiver = User::factory()->create();

        $this->actingAs($sender)
            ->postJson(route('prayer-requests.store', $receiver), [
                'request' => 'Please pray for my upcoming exams.',
            ])
            ->assertCreated()
            ->assertJson(['success' => true]);

        $notification = $receiver->notifications()->firstOrFail();
        $this->assertSame('prayer_request_received', $notification->data['type']);
        $this->assertSame('Please pray for my upcoming exams.', $notification->data['prayer_request']);
        $this->assertSame($sender->id, $notification->data['actor_id']);

        $this->actingAs($receiver)
            ->getJson(route('notifications.dropdown'))
            ->assertOk()
            ->assertJsonPath('items.0.message', 'Prayer Sender sent you a prayer request')
            ->assertJsonPath('items.0.prayer_request', 'Please pray for my upcoming exams.');

        $this->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Please pray for my upcoming exams.');
    }

    public function test_member_cannot_send_a_prayer_request_to_themselves(): void
    {
        $sender = User::factory()->create();

        $this->actingAs($sender)
            ->postJson(route('prayer-requests.store', $sender), [
                'request' => 'Please pray for me.',
            ])
            ->assertUnprocessable()
            ->assertJsonPath('error', 'You cannot send a prayer request to yourself.');

        $this->assertSame(0, $sender->notifications()->count());
    }

    public function test_prayer_request_is_required_and_limited_to_2000_characters(): void
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        $this->actingAs($sender)
            ->postJson(route('prayer-requests.store', $receiver), ['request' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('request');

        $this->postJson(route('prayer-requests.store', $receiver), [
            'request' => str_repeat('a', 2001),
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('request');
    }
}
