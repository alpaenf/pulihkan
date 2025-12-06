<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoryReaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'story_id',
        'user_id',
        'emoji',
    ];

    /**
     * Get the story that was reacted to.
     */
    public function story()
    {
        return $this->belongsTo(SharedStory::class, 'story_id');
    }

    /**
     * Get the user who reacted.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
