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
HEAD
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;
df9c6fa5bbefd0ea98dbb8b1fd0a2b5bf16fd2df

/*
|--------------------------------------------------------------------------
| FRONTEND ROUTES
|--------------------------------------------------------------------------
*/

HEAD
// Homepage
Route::get('/', fn() => view('home'));
Route::get('/home', fn() => view('home'));

Route::get('/', function () {
    return view('home');
})->name('landing');

Route::get('/home', function () {
    return view('home');
})->name('home');

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
df9c6fa5bbefd0ea98dbb8b1fd0a2b5bf16fd2df

// Dashboard (Hanya satu rute, pastikan di sini)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Registrasi manual)
|--------------------------------------------------------------------------
*/
// Rute untuk menampilkan form registrasi
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
// Rute untuk memproses data registrasi
Route::post('/register', [RegisteredUserController::class, 'store']);

/*
|--------------------------------------------------------------------------
<<<<<<< HEAD
| QUIZ ROUTES
=======
| TOPIC & LESSON
>>>>>>> df9c6fa5bbefd0ea98dbb8b1fd0a2b5bf16fd2df
|--------------------------------------------------------------------------
*/
Route::get('/lesson/{id}', [QuizController::class, 'getLesson']);
Route::post('/submit-score', [QuizController::class, 'submitScore'])->middleware('auth');

<<<<<<< HEAD
// Rute Kuis Kelas 3
// Ubah dari '/quiz/kelas3' menjadi '/quiz_class3'
Route::get('/quiz_class3', function () {
    return view('quiz.quiz_class3'); 
});

Route::get('/quiz/kelas4', function () {
    return view('quiz.quiz_class4');
})->name('quiz.kelas4');

Route::get('/quiz/kelas3', function () { return view('quiz.quiz_class3'); });
Route::get('/quiz/kelas4', function () { return view('quiz.quiz_class4'); });
Route::get('/quiz/kelas5', function () { return view('quiz.quiz_class5'); });
Route::get('/quiz/kelas6', function () { return view('quiz.quiz_class6'); });

/*
|--------------------------------------------------------------------------
| API ROUTES
|--------------------------------------------------------------------------
*/
=======
// Daftar topic
>>>>>>> df9c6fa5bbefd0ea98dbb8b1fd0a2b5bf16fd2df
Route::get('/topics', [TopicController::class, 'index']);
Route::get('/topics/{id}/lessons', [LessonController::class, 'byTopic']);
<<<<<<< HEAD
Route::post('/answer', [AnswerController::class, 'submit'])->middleware('auth');
Route::get('/dashboard-data', [DashboardController::class, 'index'])->middleware('auth');
Route::get('/result/{lesson}', [ResultController::class, 'show'])->middleware('auth');
=======

/*
|--------------------------------------------------------------------------
| ANSWER & RESULT
|--------------------------------------------------------------------------
*/

// Submit jawaban quiz
Route::post('/answer', [AnswerController::class, 'submit'])
    ->middleware('auth');

// Hasil quiz
Route::get('/result/{lesson}', [ResultController::class, 'show'])
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| DASHBOARD DATA
|--------------------------------------------------------------------------
*/

Route::get('/dashboard-data', [DashboardController::class, 'index'])
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| LEADERBOARD
|--------------------------------------------------------------------------
*/

>>>>>>> df9c6fa5bbefd0ea98dbb8b1fd0a2b5bf16fd2df
Route::get('/leaderboard', [LeaderboardController::class, 'index']);

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

<<<<<<< HEAD
// Auth bawaan Laravel (Login, Logout, dll)
=======
/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

>>>>>>> df9c6fa5bbefd0ea98dbb8b1fd0a2b5bf16fd2df
require __DIR__.'/auth.php';