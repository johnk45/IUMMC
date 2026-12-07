<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // Text content
            $table->text('body')->nullable();

            // Post type: text | media | link | mixed
            $table->enum('type', ['text', 'media', 'link', 'mixed'])->default('text');

            // Link preview (used when type is 'link' or 'mixed')
            $table->string('link_url')->nullable();
            $table->string('link_title')->nullable();
            $table->text('link_description')->nullable();
            $table->string('link_image')->nullable();
            $table->string('link_domain', 100)->nullable();

            // Visibility & moderation
            $table->enum('visibility', ['public', 'university', 'followers'])->default('public');
            $table->enum('status', ['published', 'hidden', 'removed'])->default('published');
            $table->boolean('is_edited')->default(false);

            // Cached counters
            $table->unsignedInteger('likes_count')->default(0);
            $table->unsignedInteger('comments_count')->default(0);
            $table->unsignedInteger('shares_count')->default(0);

            // Moderation audit trail
            $table->string('hidden_reason')->nullable();
            $table->foreignId('hidden_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('hidden_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('user_id');
            $table->index('type');
            $table->index('status');
            $table->index('created_at');
            $table->index('visibility');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};