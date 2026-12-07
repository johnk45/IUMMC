<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // Core media
            $table->string('video_path');
            $table->string('thumbnail_path')->nullable();
            $table->text('caption')->nullable();

            // Reel-specific metadata
            $table->unsignedInteger('duration')->nullable();
            $table->string('audio_track')->nullable();
            $table->foreignId('remix_of')->nullable()
                  ->constrained('reels')->nullOnDelete();

            // Visibility & moderation
            $table->enum('visibility', ['public', 'university', 'followers'])->default('public');
            $table->enum('status', ['published', 'hidden', 'removed'])->default('published');

            // Cached counters
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('likes_count')->default(0);
            $table->unsignedInteger('comments_count')->default(0);
            $table->unsignedInteger('shares_count')->default(0);

            // Moderation audit
            $table->string('hidden_reason')->nullable();
            $table->foreignId('hidden_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('hidden_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('user_id');
            $table->index('status');
            $table->index('visibility');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reels');
    }
};