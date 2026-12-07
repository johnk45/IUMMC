<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('account_locks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('locked_by')->constrained('users')->cascadeOnDelete();
            $table->text('reason');
            $table->dateTime('locked_at');
            $table->dateTime('expires_at');
            $table->dateTime('lifted_at')->nullable();
            $table->foreignId('lifted_by')->nullable()
                  ->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('user_id');
            $table->index('is_active');
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_locks');
    }
};