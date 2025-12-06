<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AiResult;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AnalysisController extends Controller
{
    /**
     * Get all AI analysis results for the user.
     */
    public function index(Request $request)
    {
        $results = $request->user()
            ->aiResults()
            ->with('journal')
            ->latest()
            ->paginate(20);

        return response()->json($results);
    }

    /**
     * Get the latest AI analysis result.
     */
    public function latest(Request $request)
    {
        $result = $request->user()
            ->aiResults()
            ->with('journal')
            ->latest()
            ->first();

        if (!$result) {
            return response()->json([
                'message' => 'Belum ada analisis tersedia. Tulis jurnal pertamamu!',
            ], 404);
        }

        return response()->json($result);
    }

    /**
     * Get weekly burnout trend data.
     */
    public function weeklyTrend(Request $request)
    {
        $weekAgo = Carbon::now()->subWeek();

        $results = $request->user()
            ->aiResults()
            ->where('created_at', '>=', $weekAgo)
            ->orderBy('created_at')
            ->get(['burnout_score', 'stress_level', 'created_at']);

        // Format for Chart.js
        $chartData = [
            'labels' => $results->map(fn($r) => $r->created_at->format('d M')),
            'burnout_scores' => $results->pluck('burnout_score'),
            'stress_levels' => $results->map(function($r) {
                return match($r->stress_level) {
                    'low' => 25,
                    'moderate' => 50,
                    'high' => 75,
                    'severe' => 100,
                    default => 0
                };
            }),
        ];

        return response()->json([
            'trend' => $chartData,
            'summary' => [
                'average_burnout' => round($results->avg('burnout_score'), 1),
                'highest_burnout' => $results->max('burnout_score'),
                'lowest_burnout' => $results->min('burnout_score'),
                'total_entries' => $results->count(),
            ],
        ]);
    }
}
