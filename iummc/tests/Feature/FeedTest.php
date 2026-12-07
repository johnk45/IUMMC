<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FeedTest extends TestCase
{
    use RefreshDatabase;

    public function test_feed_uses_the_signed_in_users_profile_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);
        $photoPath = 'avatars/profile-photo.jpg';
        Storage::disk('public')->put($photoPath, 'profile photo');
        $user->profile()->create(['profile_photo' => $photoPath]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee(Storage::disk('public')->url($photoPath), false)
            ->assertSee('Welcome back,')
            ->assertSee('INTER-UNIVERSITY MEDICAL MISSIONARY CONVENTION')
            ->assertSee('Connect in faith. Grow in medicine. Serve with purpose.');
    }
}
