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
        Schema::create('journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('content');
            $table->integer('mood_rating')->comment('1-5 scale');
            $table->decimal('sleep_hours', 3, 1)->comment('Hours of sleep');
            $table->integer('task_count')->comment('Number of tasks/assignments');
            $table->date('journal_date');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'journal_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('journals');
    }
};
