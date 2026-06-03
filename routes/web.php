<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Api\QuizController;

use App\Models\Topic;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuestionOption;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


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
| TEST DATA
|--------------------------------------------------------------------------
*/

// Seed topic + lesson
Route::get('/seed-test', function () {

    $topic = Topic::create([
        'title' => 'Vocabulary',
        'description' => 'Basic English Vocabulary',
        'grade' => '3',
        'icon_path' => 'vocab.png'
    ]);

    $lesson = Lesson::create([
        'topic_id' => $topic->id,
        'title' => 'Animals',
        'order' => 1,
        'xp_reward' => 10
    ]);

    return response()->json([
        'message' => 'Data inserted successfully',
        'topic' => $topic,
        'lesson' => $lesson
    ]);
});
Route::view('/login', 'auth.login');
Route::view('/register', 'auth.register');

Route::get('/home', function () {
    return view('home');
});



// Seed question + options
Route::get('/seed-question', function () {

    $question = Question::create([
        'lesson_id' => 1,
        'question_text' => 'What animal is this?',
        'type' => 'multiple_choice',
        'audio_path' => null,
        'image_path' => 'cat.png'
    ]);

    QuestionOption::create([
        'question_id' => $question->id,
        'option_text' => 'Cat',
        'is_correct' => true
    ]);

    QuestionOption::create([
        'question_id' => $question->id,
        'option_text' => 'Dog',
        'is_correct' => false
    ]);

    QuestionOption::create([
        'question_id' => $question->id,
        'option_text' => 'Bird',
        'is_correct' => false
    ]);

    QuestionOption::create([
        'question_id' => $question->id,
        'option_text' => 'Fish',
        'is_correct' => false
    ]);

    return response()->json([
        'message' => 'Question inserted successfully',
        'question' => $question
    ]);
});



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