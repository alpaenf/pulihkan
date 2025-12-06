<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Journal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'content',
        'mood_rating',
        'sleep_hours',
        'task_count',
        'journal_date',
    ];

    protected $casts = [
        'journal_date' => 'date',
        'sleep_hours' => 'decimal:1',
    ];

    /**
     * Get the user that owns the journal.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the AI result for the journal.
     */
    public function aiResult()
    {
        return $this->hasOne(AiResult::class);
    }
}
