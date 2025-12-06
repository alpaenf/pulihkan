<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Recommendation;
use App\Models\Affirmation;
use Illuminate\Http\Request;

class RecommendationController extends Controller
{
    /**
     * Get recommendations based on user's latest burnout score.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $burnoutScore = $user->latestBurnoutScore();

        $recommendations = Recommendation::active()
            ->forBurnoutScore($burnoutScore)
            ->orderBy('priority', 'desc')
            ->get();

        // Get a random affirmation
        $affirmation = Affirmation::active()->inRandomOrder()->first();

        return response()->json([
            'burnout_score' => $burnoutScore,
            'recommendations' => $recommendations,
            'affirmation' => $affirmation,
        ]);
    }

    /**
     * Get random daily affirmation.
     */
    public function dailyAffirmation(Request $request)
    {
        $affirmation = Affirmation::active()->inRandomOrder()->first();

        if (!$affirmation) {
            return response()->json([
                'message' => 'Belum ada kutipan tersedia.',
            ], 404);
        }

        return response()->json($affirmation);
    }
}
