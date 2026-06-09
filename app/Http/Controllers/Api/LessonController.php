<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lesson;

class LessonController extends Controller
{
    public function byTopic($id)
    {
        return response()->json(
            Lesson::where('topic_id', $id)
                ->orderBy('order')
                ->get()
        );
    }
}