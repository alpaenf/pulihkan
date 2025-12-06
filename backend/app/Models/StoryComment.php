<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoryComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'story_id',
        'user_id',
        'anonymous_name',
        'content',
    ];

    /**
     * Get the story that was commented on.
     */
    public function story()
    {
        return $this->belongsTo(SharedStory::class, 'story_id');
    }

    /**
     * Get the user who commented (for ownership, not display).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
