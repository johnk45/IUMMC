<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
            $table->enum('type', ['image', 'video']);
            $table->string('path');
            $table->string('thumbnail_path')->nullable(); // for videos
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('alt_text')->nullable(); // accessibility
            $table->timestamps();

            $table->index('post_id');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_media');
    }
};