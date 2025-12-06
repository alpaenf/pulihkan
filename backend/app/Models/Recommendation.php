<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'category',
        'min_burnout_score',
        'max_burnout_score',
        'icon',
        'priority',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Scope a query to only include active recommendations.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query for specific burnout score range.
     */
    public function scopeForBurnoutScore($query, int $score)
    {
        return $query->where('min_burnout_score', '<=', $score)
                    ->where('max_burnout_score', '>=', $score);
    }
}
