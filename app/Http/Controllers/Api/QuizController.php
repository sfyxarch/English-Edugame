<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\UserProgress;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function getLesson($id)
    {
        $lesson = Lesson::with('questions.options')
            ->findOrFail($id);

        return response()->json($lesson);
    }

    public function submitScore(Request $request)
    {
        $request->validate([
            'lesson_id' => 'required',
            'score' => 'required|integer'
        ]);

        UserProgress::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'lesson_id' => $request->lesson_id
            ],
            [
                'score' => $request->score,
                'is_completed' => true,
                'completed_at' => now()
            ]
        );

        return response()->json([
            'message' => 'Progress saved'
        ]);
    }
}