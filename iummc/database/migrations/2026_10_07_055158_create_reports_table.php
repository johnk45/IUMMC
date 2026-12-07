<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            $table->morphs('reportable');
            $table->enum('reason', [
                'harassment',
                'spam',
                'inappropriate',
                'hate',
                'fraud',
                'malicious_link',
                'medical_misinformation',
                'threats',
                'impersonation',
                'other',
            ]);
            $table->text('details')->nullable();
            $table->enum('status', ['pending', 'reviewed', 'dismissed', 'actioned'])
                  ->default('pending');
            $table->foreignId('reviewed_by')->nullable()
                  ->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('reporter_id');
            $table->unique(
                ['reporter_id', 'reportable_type', 'reportable_id'],
                'unique_report'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};