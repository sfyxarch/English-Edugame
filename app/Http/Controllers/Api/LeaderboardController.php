<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;

class LeaderboardController extends Controller
{
    public function index()
    {
        return response()->json(
            User::select(
                'id',
                'name',
                'xp'
            )
            ->orderByDesc('xp')
            ->take(10)
            ->get()
        );
    }
}