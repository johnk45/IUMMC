<?php

namespace Database\Seeders;

use App\Models\PostCategory;
use App\Models\Profile;
use App\Models\University;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // -----------------------------------------------------------------
        // Universities
        // -----------------------------------------------------------------
        $universities = [
            ['name' => 'Kisii University',      'short_name' => 'KSU',   'country' => 'Kenya', 'city' => 'Kisii'],
            ['name' => 'University of Nairobi', 'short_name' => 'UoN',   'country' => 'Kenya', 'city' => 'Nairobi'],
            ['name' => 'Kenyatta University',   'short_name' => 'KU',    'country' => 'Kenya', 'city' => 'Nairobi'],
            ['name' => 'Moi University',        'short_name' => 'MU',    'country' => 'Kenya', 'city' => 'Eldoret'],
            ['name' => 'Egerton University',    'short_name' => 'EU',    'country' => 'Kenya', 'city' => 'Njoro'],
            ['name' => 'Maseno University',     'short_name' => 'Maseno','country' => 'Kenya', 'city' => 'Maseno'],
        ];

        foreach ($universities as $uni) {
            University::updateOrCreate(
                ['name' => $uni['name']],
                array_merge($uni, ['is_active' => true])
            );
        }

        // -----------------------------------------------------------------
        // Post Categories
        // -----------------------------------------------------------------
        $categories = [
            ['name' => 'General',            'slug' => 'general',           'icon' => '📝', 'color' => '#6c757d', 'sort_order' => 1],
            ['name' => "God's Word",         'slug' => 'gods-word',         'icon' => '📖', 'color' => '#0d6efd', 'sort_order' => 2],
            ['name' => 'Health Message',     'slug' => 'health-message',    'icon' => '💚', 'color' => '#198754', 'sort_order' => 3],
            ['name' => 'Medical Missionary', 'slug' => 'medical-missionary','icon' => '🩺', 'color' => '#dc3545', 'sort_order' => 4],
            ['name' => 'Natural Remedies',   'slug' => 'natural-remedies',  'icon' => '🌿', 'color' => '#20c997', 'sort_order' => 5],
            ['name' => 'NEWSTART',           'slug' => 'newstart',          'icon' => '🌅', 'color' => '#fd7e14', 'sort_order' => 6],
            ['name' => 'Mission Report',     'slug' => 'mission-report',    'icon' => '📋', 'color' => '#6f42c1', 'sort_order' => 7],
            ['name' => 'University',         'slug' => 'university',        'icon' => '🏫', 'color' => '#0dcaf0', 'sort_order' => 8],
            ['name' => 'Events',             'slug' => 'events',            'icon' => '📅', 'color' => '#ffc107', 'sort_order' => 9],
        ];

        foreach ($categories as $cat) {
            PostCategory::updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true])
            );
        }

        // -----------------------------------------------------------------
        // Super Admin
        // -----------------------------------------------------------------
        $adminUniversity = University::where('short_name', 'KSU')->first();

        $admin = User::updateOrCreate(
            ['email' => 'admin@iummc.local'],
            [
                'name'              => 'IUMMC Admin',
                'full_name'         => 'IUMMC Super Admin',
                'password'          => 'ChangeMe123!',    // auto-hashed by cast
                'role'              => 'super_admin',
                'university_id'     => $adminUniversity?->id,
                'is_active'         => true,
                'is_verified'       => true,
                'email_verified_at' => now(),
            ]
        );

        // Create a profile for the admin if missing
        Profile::updateOrCreate(
            ['user_id' => $admin->id],
            ['bio' => 'IUMMC Platform Super Administrator']
        );

        // -----------------------------------------------------------------
        // Confirmation
        // -----------------------------------------------------------------
        $this->command->info('Seeded: '.University::count().' universities');
        $this->command->info('Seeded: '.PostCategory::count().' categories');
        $this->command->info('Super Admin: admin@iummc.local / ChangeMe123!');

 $this->call(DemoPostsSeeder::class);

    }
}