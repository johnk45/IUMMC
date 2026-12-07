<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Profile;
use App\Models\University;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoPostsSeeder extends Seeder
{
    public function run(): void
    {
        $universities = University::all();
        $demoUsers = [];

        $names = [
            'Mary Wanjiku',
            'Peter Otieno',
            'Grace Mwikali',
            'Samuel Kiprop',
            'Esther Nyambura',
        ];

        foreach ($names as $i => $name) {
            $email = strtolower(str_replace(' ', '.', $name)) . '@demo.local';

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name'              => $name,
                    'full_name'         => $name,
                    'password'          => 'password123',
                    'role'              => 'student',
                    'university_id'     => $universities[$i % $universities->count()]->id,
                    'is_active'         => true,
                    'is_verified'       => $i < 2,
                    'email_verified_at' => now(),
                ]
            );

            Profile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'bio'            => 'Medical missionary in training. Learning natural remedies and NEWSTART.',
                    'ministry_focus' => 'Health evangelism',
                    'availability'   => 'available',
                ]
            );

            $demoUsers[] = $user;
        }

        $posts = [
            [
                'body'       => "Starting my first aid training this week! Grateful for the opportunity to serve. 🙏",
                'categories' => ['general'],
            ],
            [
                'body'       => "\"Beloved, I pray that all may go well with you and that you may be in good health, as it goes well with your soul.\" — 3 John 1:2",
                'categories' => ['gods-word'],
            ],
            [
                'body'       => "Natural remedies tip: A simple charcoal poultice can help draw out infection. Mix activated charcoal with water to form a paste, apply to a cloth, and place on the affected area.",
                'categories' => ['natural-remedies', 'medical-missionary'],
            ],
            [
                'body'       => "NEWSTART — N for Nutrition. A plant-based diet rich in whole foods strengthens the body and mind for service. What did you eat today? 🌱",
                'categories' => ['newstart', 'health-message'],
            ],
            [
                'body'       => "Amazing outreach last weekend at Kisii — we screened over 120 people for blood pressure and diabetes. God is good!",
                'categories' => ['medical-missionary', 'mission-report'],
            ],
        ];

        foreach ($posts as $i => $data) {
            $user = $demoUsers[$i % count($demoUsers)];

            $post = Post::create([
                'user_id'    => $user->id,
                'body'       => $data['body'],
                'type'       => 'text',
                'visibility' => 'public',
                'status'     => 'published',
            ]);

            $categoryIds = PostCategory::whereIn('slug', $data['categories'])->pluck('id');
            $post->categories()->attach($categoryIds);

            $user->increment('posts_count');
        }

        $this->command->info('Seeded '.count($posts).' demo posts across '.count($demoUsers).' demo users.');
    }
}