<?php

namespace App\Jobs;

use App\Models\Journal;
use App\Models\AiResult;
use App\Services\AiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class AnalyzeJournalJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Journal $journal
    ) {}

    /**
     * Execute the job.
     */
    public function handle(AiService $aiService): void
    {
        try {
            // Call AI service to analyze journal
            $analysis = $aiService->analyzeJournal(
                $this->journal->content,
                $this->journal->mood_rating,
                $this->journal->sleep_hours,
                $this->journal->task_count
            );

            // Save AI result
            AiResult::create([
                'journal_id' => $this->journal->id,
                'user_id' => $this->journal->user_id,
                'burnout_score' => $analysis['burnout_score'],
                'stress_level' => $analysis['stress_level'],
                'dominant_emotion' => $analysis['dominant_emotion'],
                'emotion_scores' => $analysis['emotion_scores'],
                'sentiment_score' => $analysis['sentiment_score'],
                'sentiment_label' => $analysis['sentiment_label'],
                'ai_summary' => $analysis['summary'],
            ]);

            Log::info("AI analysis completed for journal {$this->journal->id}");
        } catch (\Exception $e) {
            Log::error("AI analysis failed for journal {$this->journal->id}: " . $e->getMessage());
            throw $e;
        }
    }
}
