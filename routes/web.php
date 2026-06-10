<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Api\QuizController;
use App\Http\Controllers\Api\TopicController;
use App\Http\Controllers\Api\LessonController;
use App\Http\Controllers\Api\AnswerController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ResultController;
use App\Http\Controllers\Api\LeaderboardController;
use App\Http\Controllers\Auth\RegisteredUserController;

/*
|--------------------------------------------------------------------------
| FRONTEND ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => view('home'))->name('landing');
Route::get('/home', fn() => view('home'))->name('home');

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

/*
|--------------------------------------------------------------------------
| QUIZ, TOPIC & LESSON ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/lesson/{id}', [QuizController::class, 'getLesson']);
Route::post('/submit-score', [QuizController::class, 'submitScore'])->middleware('auth');

// Rute Kuis (Manual View)
Route::get('/quiz/kelas3', function () { return view('quiz.quiz_class3'); })->name('quiz.kelas3');
Route::get('/quiz/kelas4', function () { return view('quiz.quiz_class4'); })->name('quiz.kelas4');
Route::get('/quiz/kelas5', function () { return view('quiz.quiz_class5'); })->name('quiz.kelas5');
Route::get('/quiz/kelas6', function () { return view('quiz.quiz_class6'); })->name('quiz.kelas6');

// Topic & Lesson API
Route::get('/topics', [TopicController::class, 'index']);
Route::get('/topics/{id}/lessons', [LessonController::class, 'byTopic']);

/*
|--------------------------------------------------------------------------
| ANSWER, RESULT & DASHBOARD DATA
|--------------------------------------------------------------------------
*/
Route::post('/answer', [AnswerController::class, 'submit'])->middleware('auth');
Route::get('/result/{lesson}', [ResultController::class, 'show'])->middleware('auth');
Route::get('/dashboard-data', [DashboardController::class, 'index'])->middleware('auth');

/*
|--------------------------------------------------------------------------
| LEADERBOARD
|--------------------------------------------------------------------------
*/
Route::get('/leaderboard', [LeaderboardController::class, 'index']);

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // INI YANG BENAR: Panggil Controller, jangan pakai Closure
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Fitur edit profil (bawaan Laravel)
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');

    Route::post('/submit-score', [App\Http\Controllers\Api\QuizController::class, 'submitScore'])->middleware('auth');
});

// Auth bawaan Laravel (Login, Logout, dll)
require __DIR__.'/auth.php';