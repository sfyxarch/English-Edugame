<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Api\QuizController;
use App\Http\Controllers\Api\TopicController;
use App\Http\Controllers\Api\LessonController;
use App\Http\Controllers\Api\AnswerController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ResultController;
use App\Http\Controllers\Api\LeaderboardController;


use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('auth.login'); // Mengarah ke file login.blade.php
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| QUIZ ROUTES
|--------------------------------------------------------------------------
*/

// Ambil lesson + questions + options
Route::get('/lesson/{id}', [QuizController::class, 'getLesson']);

// Simpan score player
Route::post('/submit-score', [QuizController::class, 'submitScore'])
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| NEW API ROUTES
|--------------------------------------------------------------------------
*/

// Homepage - daftar topic
Route::get('/topics', [TopicController::class, 'index']);

// Lesson berdasarkan topic
Route::get('/topics/{id}/lessons', [LessonController::class, 'byTopic']);

// Submit jawaban quiz
Route::post('/answer', [AnswerController::class, 'submit'])
    ->middleware('auth');

// Dashboard user
Route::get('/dashboard-data', [DashboardController::class, 'index'])
    ->middleware('auth');

// Hasil quiz
Route::get('/result/{lesson}', [ResultController::class, 'show'])
    ->middleware('auth');

// Leaderboard
Route::get('/leaderboard', [LeaderboardController::class, 'index']);

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


require __DIR__.'/auth.php';