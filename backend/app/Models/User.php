<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'university',
        'major',
        'semester',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Get the journals for the user.
     */
    public function journals()
    {
        return $this->hasMany(Journal::class);
    }

    /**
     * Get the AI results for the user.
     */
    public function aiResults()
    {
        return $this->hasMany(AiResult::class);
    }

    /**
     * Get AI conversations for the user.
     */
    public function aiConversations()
    {
        return $this->hasMany(AiConversation::class);
    }

    /**
     * Get shared stories for the user.
     */
    public function sharedStories()
    {
        return $this->hasMany(SharedStory::class);
    }

    /**
     * Get latest burnout score
     */
    public function latestBurnoutScore()
    {
        return $this->aiResults()->latest()->first()?->burnout_score ?? 0;
    }
}
