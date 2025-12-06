<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\AnalyzeJournalJob;
use App\Models\Journal;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JournalController extends Controller
{
    /**
     * Display a listing of the user's journals.
     */
    public function index(Request $request)
    {
        $journals = $request->user()
            ->journals()
            ->with('aiResult')
            ->latest('journal_date')
            ->paginate(10);

        return response()->json($journals);
    }

    /**
     * Store a newly created journal.
     */
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|min:50',
            'mood_rating' => 'required|integer|min:1|max:5',
            'sleep_hours' => 'required|numeric|min:0|max:24',
            'task_count' => 'required|integer|min:0',
            'journal_date' => 'nullable|date',
        ]);

        $journal = $request->user()->journals()->create([
            'content' => $request->content,
            'mood_rating' => $request->mood_rating,
            'sleep_hours' => $request->sleep_hours,
            'task_count' => $request->task_count,
            'journal_date' => $request->journal_date ?? Carbon::today(),
        ]);

        // Call REAL AI Service
        try {
            $aiService = app(\App\Services\AiService::class);
            $aiResult = $aiService->analyzeJournal($journal);
            
            $journal->aiResult()->create(array_merge($aiResult, [
                'user_id' => $request->user()->id,
            ]));
            
            return response()->json([
                'message' => 'Jurnal berhasil disimpan dengan AI analysis!',
                'journal' => $journal->load('aiResult'),
            ], 201);
            
        } catch (\Exception $e) {
            // Fallback to simple calculation if AI service fails
            \Log::error('AI Service failed: ' . $e->getMessage());
            
            $burnoutScore = $this->calculateSimpleBurnout($request);
            
            $journal->aiResult()->create([
                'user_id' => $request->user()->id,
                'emotions' => json_encode([
                    'joy' => rand(10, 30),
                    'sadness' => rand(20, 40),
                    'anger' => rand(5, 20),
                    'fear' => rand(10, 30),
                    'surprise' => rand(5, 15),
                    'disgust' => rand(0, 10),
                    'neutral' => rand(20, 40),
                ]),
                'sentiment' => $request->mood_rating >= 4 ? 'positive' : ($request->mood_rating <= 2 ? 'negative' : 'neutral'),
                'stress_level' => $burnoutScore > 70 ? 'high' : ($burnoutScore > 40 ? 'moderate' : 'low'),
                'burnout_score' => $burnoutScore,
                'burnout_level' => $burnoutScore > 70 ? 'Tinggi' : ($burnoutScore > 40 ? 'Sedang' : 'Rendah'),
                'insights' => 'Analisis berdasarkan mood, jam tidur, dan beban tugas Anda. (Fallback mode)',
            ]);
            
            return response()->json([
                'message' => 'Jurnal berhasil disimpan dengan analisis fallback.',
                'journal' => $journal->load('aiResult'),
            ], 201);
        }
    }
    
    /**
     * Calculate simple burnout score from input
     */
    private function calculateSimpleBurnout($request)
    {
        $score = 0;
        
        // Mood rating (lower = higher burnout)
        $score += (5 - $request->mood_rating) * 15;
        
        // Sleep hours (less sleep = higher burnout)
        if ($request->sleep_hours < 6) {
            $score += 25;
        } elseif ($request->sleep_hours < 7) {
            $score += 15;
        }
        
        // Task count (more tasks = higher burnout)
        if ($request->task_count > 10) {
            $score += 30;
        } elseif ($request->task_count > 5) {
            $score += 20;
        } elseif ($request->task_count > 3) {
            $score += 10;
        }
        
        return min(100, $score);
    }

    /**
     * Display the specified journal.
     */
    public function show(Request $request, Journal $journal)
    {
        // Check ownership
        if ($journal->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $journal->load('aiResult');

        return response()->json($journal);
    }

    /**
     * Remove the specified journal.
     */
    public function destroy(Request $request, Journal $journal)
    {
        // Check ownership
        if ($journal->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $journal->delete();

        return response()->json([
            'message' => 'Jurnal berhasil dihapus.',
        ]);
    }
}
