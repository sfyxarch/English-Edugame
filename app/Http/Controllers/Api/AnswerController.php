<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\QuestionOption;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
    public function submit(Request $request)
    {
        $request->validate([
            'option_id' => 'required|exists:question_options,id',
        ]);

        $option = QuestionOption::findOrFail(
            $request->option_id
        );

        $user = auth()->user();

        if ($option->is_correct) {

            $user->increment('xp', 10);

            return response()->json([
                'correct' => true,
                'xp_gained' => 10,
                'total_xp' => $user->fresh()->xp
            ]);
        }

        $user->decrement('hearts', 1);

        return response()->json([
            'correct' => false,
            'hearts_left' => $user->fresh()->hearts
        ]);
    }
}