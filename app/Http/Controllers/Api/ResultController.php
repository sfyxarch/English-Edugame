<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserProgress;

class ResultController extends Controller
{
    public function show($lessonId)
    {
        $progress = UserProgress::where(
            'lesson_id',
            $lessonId
        )->first();

        if (!$progress) {
            return response()->json([
                'message' => 'Result not found'
            ], 404);
        }

        return response()->json([
            'score' => $progress->score,
            'completed' => $progress->is_completed,
            'completed_at' => $progress->completed_at
        ]);
    }
}