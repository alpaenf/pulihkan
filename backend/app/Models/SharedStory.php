<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SharedStory extends Model
{
    use HasFactory;

    protected $fillable = [
        'journal_id',
        'user_id',
        'anonymous_name',
        'content',
        'emotion',
        'is_active',
        'view_count',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the journal that was shared.
     */
    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }

    /**
     * Get the user who shared (for ownership, not display).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all reactions for this story.
     */
    public function reactions()
    {
        return $this->hasMany(StoryReaction::class, 'story_id');
    }

    /**
     * Get all comments for this story.
     */
    public function comments()
    {
        return $this->hasMany(StoryComment::class, 'story_id');
    }

    /**
     * Check if user has reacted to this story.
     */
    public function hasReaction($userId, $emoji = null)
    {
        $query = $this->reactions()->where('user_id', $userId);
        
        if ($emoji) {
            $query->where('emoji', $emoji);
        }
        
        return $query->exists();
    }

    /**
     * Get reaction counts grouped by emoji.
     */
    public function getReactionCountsAttribute()
    {
        return $this->reactions()
            ->selectRaw('emoji, count(*) as count')
            ->groupBy('emoji')
            ->pluck('count', 'emoji')
            ->toArray();
    }

    /**
     * Increment view count.
     */
    public function incrementViews()
    {
        $this->increment('view_count');
    }
}
