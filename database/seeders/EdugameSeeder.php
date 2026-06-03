<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Topic;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuestionOption;

class EdugameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        /*
        |--------------------------------------------------------------------------
        | KELAS 3 - VOCABULARY
        |--------------------------------------------------------------------------
        */

        $topic = Topic::create([
            'title' => 'Vocabulary',
            'description' => 'Basic vocabulary for grade 3',
            'grade' => '3',
            'icon_path' => 'vocabulary.png'
        ]);

        $lesson = Lesson::create([
            'topic_id' => $topic->id,
            'title' => 'Fruits',
            'order' => 1,
            'xp_reward' => 10
        ]);

        $question = Question::create([
            'lesson_id' => $lesson->id,
            'question_text' => 'What is this?',
            'type' => 'multiple_choice',
            'image_path' => 'apple.png'
        ]);

        QuestionOption::insert([
            [
                'question_id' => $question->id,
                'option_text' => 'Apple',
                'is_correct' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_id' => $question->id,
                'option_text' => 'Banana',
                'is_correct' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_id' => $question->id,
                'option_text' => 'Orange',
                'is_correct' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_id' => $question->id,
                'option_text' => 'Mango',
                'is_correct' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | KELAS 4 - GREETING
        |--------------------------------------------------------------------------
        */

        $topic2 = Topic::create([
            'title' => 'Greeting',
            'description' => 'Greeting expressions',
            'grade' => '4',
            'icon_path' => 'greeting.png'
        ]);

        $lesson2 = Lesson::create([
            'topic_id' => $topic2->id,
            'title' => 'Good Morning',
            'order' => 1,
            'xp_reward' => 15
        ]);

        $question2 = Question::create([
            'lesson_id' => $lesson2->id,
            'question_text' => 'What do you say when you meet your teacher at 7 a.m.?',
            'type' => 'multiple_choice',
            'audio_path' => 'good_morning.mp3'
        ]);

        QuestionOption::insert([
            [
                'question_id' => $question2->id,
                'option_text' => 'Good Night',
                'is_correct' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_id' => $question2->id,
                'option_text' => 'Good Morning',
                'is_correct' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_id' => $question2->id,
                'option_text' => 'Goodbye',
                'is_correct' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_id' => $question2->id,
                'option_text' => 'Thank You',
                'is_correct' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | KELAS 5 - FILL IN THE BLANK
        |--------------------------------------------------------------------------
        */

        $topic3 = Topic::create([
            'title' => 'Grammar',
            'description' => 'Basic grammar exercises',
            'grade' => '5',
            'icon_path' => 'grammar.png'
        ]);

        $lesson3 = Lesson::create([
            'topic_id' => $topic3->id,
            'title' => 'Simple Sentences',
            'order' => 1,
            'xp_reward' => 20
        ]);

        $question3 = Question::create([
            'lesson_id' => $lesson3->id,
            'question_text' => 'My name ___ Budi.',
            'type' => 'multiple_choice',
        ]);

        QuestionOption::insert([
            [
                'question_id' => $question3->id,
                'option_text' => 'am',
                'is_correct' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_id' => $question3->id,
                'option_text' => 'is',
                'is_correct' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_id' => $question3->id,
                'option_text' => 'are',
                'is_correct' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_id' => $question3->id,
                'option_text' => 'be',
                'is_correct' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}