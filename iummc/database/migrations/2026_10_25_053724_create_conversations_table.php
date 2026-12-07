<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_one_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('user_two_id')->constrained('users')->cascadeOnDelete();

            // Denormalized — NO foreign key constraint because
            // messages.conversation_id points back to this table
            // (circular reference). Enforce at app level instead.
            $table->unsignedBigInteger('last_message_id')->nullable();
            $table->timestamp('last_message_at')->nullable();

            $table->timestamps();

            $table->unique(['user_one_id', 'user_two_id']);
            $table->index('last_message_at');
            $table->index('user_one_id');
            $table->index('user_two_id');
            $table->index('last_message_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};