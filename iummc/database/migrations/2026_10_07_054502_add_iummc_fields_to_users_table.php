<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Identity & contact
            $table->string('full_name')->nullable()->after('name');
            $table->string('phone', 20)->nullable()->after('email');

            // Role-based access control
            $table->enum('role', [
                'super_admin',
                'content_manager',
                'university_admin',
                'mentor',
                'student',
            ])->default('student')->after('password');

            // University affiliation
            $table->foreignId('university_id')->nullable()
                  ->after('role')
                  ->constrained('universities')
                  ->nullOnDelete();

            // Status flags
            $table->boolean('is_active')->default(true)->after('university_id');
            $table->boolean('is_verified')->default(false)->after('is_active');
            $table->timestamp('last_seen_at')->nullable()->after('is_verified');

            // Cached counters (Facebook-style profile stats)
            $table->unsignedInteger('followers_count')->default(0)->after('last_seen_at');
            $table->unsignedInteger('following_count')->default(0)->after('followers_count');
            $table->unsignedInteger('friends_count')->default(0)->after('following_count');
            $table->unsignedInteger('posts_count')->default(0)->after('friends_count');

            // Indexes
            $table->index('role');
            $table->index('university_id');
            $table->index('last_seen_at');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('university_id');
            $table->dropColumn([
                'full_name', 'phone', 'role', 'is_active',
                'is_verified', 'last_seen_at',
                'followers_count', 'following_count',
                'friends_count', 'posts_count',
            ]);
        });
    }
};