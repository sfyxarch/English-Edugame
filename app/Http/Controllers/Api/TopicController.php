<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Topic;

class TopicController extends Controller
{
    public function index()
    {
        return response()->json(
            Topic::orderBy('grade')->get()
        );
    }
}