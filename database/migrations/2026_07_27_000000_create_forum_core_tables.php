<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('forums', function (Blueprint $table) {
            $table->id(); $table->foreignId('parent_id')->nullable()->constrained('forums')->nullOnDelete();
            $table->string('title'); $table->string('slug')->unique(); $table->text('description')->nullable(); $table->unsignedInteger('position')->default(0); $table->boolean('is_private')->default(false); $table->timestamps();
        });
        Schema::create('topics', function (Blueprint $table) {
            $table->id(); $table->foreignId('forum_id')->constrained()->cascadeOnDelete(); $table->foreignId('user_id')->index();
            $table->string('title'); $table->string('slug')->unique(); $table->text('excerpt')->nullable(); $table->json('tags')->nullable(); $table->string('status')->default('open');
            $table->boolean('is_pinned')->default(false); $table->boolean('is_announcement')->default(false); $table->boolean('is_solved')->default(false); $table->timestamp('last_posted_at')->nullable(); $table->timestamps(); $table->fullText(['title', 'excerpt']);
        });
        Schema::create('posts', function (Blueprint $table) {
            $table->id(); $table->foreignId('topic_id')->constrained()->cascadeOnDelete(); $table->foreignId('user_id')->index();
            $table->longText('body_markdown'); $table->longText('body_html'); $table->unsignedInteger('revision')->default(1); $table->boolean('is_solution')->default(false); $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('posts'); Schema::dropIfExists('topics'); Schema::dropIfExists('forums'); }
};
