<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Shared stories table (anonymous journal sharing)
        Schema::create('shared_stories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Track owner, but display anonymous
            $table->string('anonymous_name')->default('Anonymous'); // e.g. "Anonymous Pejuang", "Anonymous Survivor"
            $table->text('content'); // Journal content (may be shortened)
            $table->string('emotion')->nullable(); // Dominant emotion
            $table->boolean('is_active')->default(true); // Can be hidden by user
            $table->integer('view_count')->default(0);
            $table->timestamps();
        });

        // Story reactions table (emoji reactions)
        Schema::create('story_reactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('story_id')->constrained('shared_stories')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('emoji'); // '❤️', '🤗', '💪', '🙏', '✨'
            $table->timestamps();
            
            // One reaction per user per story
            $table->unique(['story_id', 'user_id']);
        });

        // Story comments table (supportive comments)
        Schema::create('story_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('story_id')->constrained('shared_stories')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('anonymous_name')->default('Anonymous'); // Also anonymous
            $table->text('content');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('story_comments');
        Schema::dropIfExists('story_reactions');
        Schema::dropIfExists('shared_stories');
    }
};
