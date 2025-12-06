<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiService
{
    protected string $baseUrl;
    protected int $timeout;

    public function __construct()
    {
        $this->baseUrl = config('services.ai.url');
        $this->timeout = config('services.ai.timeout', 30);
    }

    /**
     * Analyze journal content using AI service
     */
    public function analyzeJournal($journal): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/analyze", [
                    'text' => $journal->content,
                    'mood_rating' => $journal->mood_rating,
                    'sleep_hours' => $journal->sleep_hours,
                    'task_count' => $journal->task_count,
                ]);

            if ($response->failed()) {
                Log::error('AI Service failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                
                // Return default values on failure
                return $this->getDefaultAnalysis();
            }

            $data = $response->json();
            
            // Transform AI response to database format
            return [
                'emotion_scores' => json_encode($data['emotion_scores']),
                'dominant_emotion' => $data['dominant_emotion'],
                'sentiment_label' => $data['sentiment_label'],
                'sentiment_score' => $data['sentiment_score'],
                'stress_level' => $data['stress_level'],
                'burnout_score' => $data['burnout_score'],
                'ai_summary' => $data['summary'],
                'movie_recommendations' => json_encode($data['movie_recommendations'] ?? []),
                'music_recommendations' => json_encode($data['music_recommendations'] ?? []),
            ];
            
        } catch (\Exception $e) {
            Log::error('AI Service exception: ' . $e->getMessage());
            return $this->getDefaultAnalysis();
        }
    }
    
    /**
     * Get burnout level label
     */
    protected function getBurnoutLevel(int $score): string
    {
        if ($score < 30) return 'Rendah';
        if ($score < 50) return 'Sedang';
        if ($score < 70) return 'Tinggi';
        return 'Sangat Tinggi';
    }

    /**
     * Get default analysis when AI service fails
     */
    protected function getDefaultAnalysis(): array
    {
        return [
            'emotion_scores' => json_encode([
                'neutral' => 50,
                'sadness' => 25,
                'joy' => 15,
                'fear' => 10,
            ]),
            'dominant_emotion' => 'neutral',
            'sentiment_label' => 'neutral',
            'sentiment_score' => 0.5,
            'stress_level' => 'moderate',
            'burnout_score' => 50,
            'ai_summary' => 'Analisis AI tidak tersedia saat ini. Menggunakan analisis fallback.',
            'movie_recommendations' => json_encode([]),
            'music_recommendations' => json_encode([]),
        ];
    }
}
