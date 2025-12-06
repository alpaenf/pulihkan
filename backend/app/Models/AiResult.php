<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'journal_id',
        'user_id',
        'burnout_score',
        'stress_level',
        'dominant_emotion',
        'emotion_scores',
        'sentiment_score',
        'sentiment_label',
        'ai_summary',
        'movie_recommendations',
        'music_recommendations',
    ];

    protected $casts = [
        'emotion_scores' => 'array',
        'sentiment_score' => 'decimal:2',
        'movie_recommendations' => 'array',
        'music_recommendations' => 'array',
    ];

    /**
     * Get the journal that owns the AI result.
     */
    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }

    /**
     * Get the user that owns the AI result.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get burnout level label
     */
    public function getBurnoutLevelAttribute(): string
    {
        return match(true) {
            $this->burnout_score < 30 => 'Baik',
            $this->burnout_score < 50 => 'Waspada',
            $this->burnout_score < 70 => 'Tinggi',
            default => 'Kritis'
        };
    }
}
