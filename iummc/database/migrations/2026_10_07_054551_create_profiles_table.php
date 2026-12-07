<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()
                  ->constrained('users')->cascadeOnDelete();

            // Media
            $table->string('profile_photo')->nullable();
            $table->string('cover_photo')->nullable();

            // Basic info
            $table->text('bio')->nullable();
            $table->string('course')->nullable();
            $table->tinyInteger('year_of_study')->nullable();
            $table->enum('gender', ['male', 'female', 'prefer_not_to_say'])->nullable();
            $table->json('interests')->nullable();
            $table->text('missionary_experience')->nullable();
            $table->string('location')->nullable();

            // IUMMC-specific fields
            $table->string('ministry_focus', 100)->nullable();
            $table->enum('availability', [
                'available',
                'busy',
                'on_mission',
                'not_available',
            ])->default('available');
            $table->json('languages')->nullable();
            $table->text('certifications')->nullable();

            $table->timestamps();

            // Indexes for filtering
            $table->index('ministry_focus');
            $table->index('availability');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};