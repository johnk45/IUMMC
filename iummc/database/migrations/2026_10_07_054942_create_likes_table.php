<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->morphs('likeable');
            $table->enum('reaction_type', [
                'like',     // default
                'love',
                'amen',     // IUMMC-specific: affirmation of spiritual content
                'praying',  // IUMMC-specific: "I'll pray for this"
                'sad',
                'wow',
            ])->default('like');
            $table->timestamps();

            $table->unique(['user_id', 'likeable_type', 'likeable_id'], 'unique_like');
            $table->index('reaction_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};