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
        Schema::create('ai_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('burnout_score')->comment('0-100 scale');
            $table->string('stress_level')->comment('low, moderate, high, severe');
            $table->string('dominant_emotion')->nullable();
            $table->json('emotion_scores')->nullable()->comment('JSON of emotion detection results');
            $table->decimal('sentiment_score', 3, 2)->nullable()->comment('-1 to 1 scale');
            $table->string('sentiment_label')->nullable()->comment('negative, neutral, positive');
            $table->text('ai_summary')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index('burnout_score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_results');
    }
};
