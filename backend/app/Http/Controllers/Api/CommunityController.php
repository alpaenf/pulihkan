<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SharedStory;
use App\Models\StoryReaction;
use App\Models\StoryComment;
use App\Models\Journal;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    /**
     * Get all shared stories (community feed).
     */
    public function index(Request $request)
    {
        $stories = SharedStory::where('is_active', true)
            ->with(['reactions', 'comments'])
            ->withCount(['reactions', 'comments'])
            ->latest()
            ->paginate(20);

        // Add reaction counts and user's reaction
        $stories->each(function ($story) use ($request) {
            $story->reaction_counts = $story->reactionCounts;
            $story->user_reacted = $request->user() 
                ? $story->reactions()->where('user_id', $request->user()->id)->value('emoji')
                : null;
        });

        return response()->json($stories);
    }

    /**
     * Share a journal as anonymous story.
     */
    public function share(Request $request)
    {
        $request->validate([
            'journal_id' => 'required|exists:journals,id',
            'anonymous_name' => 'nullable|string|max:50',
        ]);

        $user = $request->user();
        $journal = $user->journals()->findOrFail($request->journal_id);

        // Check if already shared
        $existing = SharedStory::where('journal_id', $journal->id)->first();
        if ($existing) {
            return response()->json([
                'message' => 'Journal sudah pernah dibagikan',
                'story' => $existing
            ], 400);
        }

        // Generate random anonymous name if not provided
        $anonymousNames = [
            'Anonymous Pejuang', 'Anonymous Survivor', 'Anonymous Warrior',
            'Anonymous Fighter', 'Anonymous Hero', 'Anonymous Champion',
            'Pejuang Tangguh', 'Jiwa Kuat', 'Hati Tabah'
        ];
        
        $anonymousName = $request->anonymous_name 
            ?? $anonymousNames[array_rand($anonymousNames)];

        // Create shared story
        $story = SharedStory::create([
            'journal_id' => $journal->id,
            'user_id' => $user->id,
            'anonymous_name' => $anonymousName,
            'content' => strlen($journal->content) > 500 
                ? substr($journal->content, 0, 500) . '...' 
                : $journal->content,
            'emotion' => $journal->aiResult->dominant_emotion ?? null,
        ]);

        return response()->json([
            'message' => 'Cerita berhasil dibagikan ke komunitas',
            'story' => $story
        ], 201);
    }

    /**
     * Unshare a story (hide from community).
     */
    public function unshare(Request $request, $id)
    {
        $story = $request->user()
            ->sharedStories()
            ->findOrFail($id);

        $story->update(['is_active' => false]);

        return response()->json([
            'message' => 'Cerita dihapus dari komunitas'
        ]);
    }

    /**
     * React to a story.
     */
    public function react(Request $request, $id)
    {
        $request->validate([
            'emoji' => 'required|in:❤️,🤗,💪,🙏,✨,👏,🫂',
        ]);

        $story = SharedStory::findOrFail($id);
        $user = $request->user();

        // Toggle reaction
        $existing = StoryReaction::where('story_id', $id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            if ($existing->emoji === $request->emoji) {
                // Remove reaction
                $existing->delete();
                return response()->json([
                    'message' => 'Reaksi dihapus',
                    'action' => 'removed'
                ]);
            } else {
                // Update reaction
                $existing->update(['emoji' => $request->emoji]);
                return response()->json([
                    'message' => 'Reaksi diubah',
                    'action' => 'updated',
                    'reaction' => $existing
                ]);
            }
        } else {
            // Add new reaction
            $reaction = StoryReaction::create([
                'story_id' => $id,
                'user_id' => $user->id,
                'emoji' => $request->emoji,
            ]);

            return response()->json([
                'message' => 'Reaksi ditambahkan',
                'action' => 'added',
                'reaction' => $reaction
            ]);
        }
    }

    /**
     * Comment on a story.
     */
    public function comment(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string|min:1|max:500',
            'anonymous_name' => 'nullable|string|max:50',
        ]);

        $story = SharedStory::findOrFail($id);
        
        $anonymousNames = [
            'Anonymous Supporter', 'Anonymous Friend', 'Anonymous Listener',
            'Teman Setia', 'Sahabat Baik', 'Pendengar Setia'
        ];
        
        $anonymousName = $request->anonymous_name 
            ?? $anonymousNames[array_rand($anonymousNames)];

        $comment = StoryComment::create([
            'story_id' => $id,
            'user_id' => $request->user()->id,
            'anonymous_name' => $anonymousName,
            'content' => $request->content,
        ]);

        return response()->json([
            'message' => 'Komentar berhasil ditambahkan',
            'comment' => $comment
        ], 201);
    }

    /**
     * Get comments for a story.
     */
    public function getComments($id)
    {
        $comments = StoryComment::where('story_id', $id)
            ->latest()
            ->get();

        return response()->json($comments);
    }

    /**
     * Check if user has shared a specific journal.
     */
    public function checkShared(Request $request, $journalId)
    {
        $shared = SharedStory::where('journal_id', $journalId)
            ->where('user_id', $request->user()->id)
            ->where('is_active', true)
            ->exists();

        return response()->json(['shared' => $shared]);
    }
}
