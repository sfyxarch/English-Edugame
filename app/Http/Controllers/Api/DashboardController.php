<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserProgress;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return response()->json([
            'name' => $user->name,
            'xp' => $user->xp,
            'hearts' => $user->hearts,
            'streak' => $user->streak,
            'completed_lessons' =>
                UserProgress::where(
                    'user_id',
                    $user->id
                )->count()
        ]);
    }
}