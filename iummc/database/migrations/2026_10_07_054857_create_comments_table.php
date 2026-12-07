<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
Schema::create('comments',function (Blueprint $table){
$table->id();
$table->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
$table->foreignId('parent_id')->nullable()
->constrained('comments')->cascadeOnDelete();
$table->enum('status',['published','hidden','removed'])->default('published');
$table->unsignedInteger('likes_count')->default(0);
$table->string('hidden_reason')->nullable();
$table->foreignId('hidden_by')->nullable()->constrained('users')->nullOnDelete();
$table->timestamp('hidden_at')->nullable();
$table->timestamps();
$table->softDeletes();

$table->index('post_id');
$table->index('user_id');
$table->index('parent_id');
$table->index('status');
});
}
public function down(): void
{
Schema::dropIfExists('comments');
}
};
