@extends('layouts.app')

@section('content')
<div id="quiz-app" class="min-h-screen bg-[#FDFBF7] font-sans relative" x-data="quizData()">
    <nav class="bg-[#87CEFA] p-4 flex items-center">
        <a href="{{ route('dashboard') }}" class="bg-white text-[#FFB3B3] px-4 py-1 rounded-full font-bold shadow-sm">← Keluar</a>
    </nav>

    <div class="max-w-4xl mx-auto p-6" x-show="!showResult">
        <h1 class="text-3xl font-bold text-[#5C5C8A] text-center mb-6" x-text="'Kelas 3 - Level ' + currentLevel"></h1>
        <div class="flex justify-between items-center mb-6">
            <p class="text-2xl font-bold text-[#5C5C8A]" x-text="'Soal ' + (currentIndex + 1) + '-10'"></p>
            <div class="flex gap-2 text-3xl" x-html="renderLives()"></div>
        </div>

        <div class="bg-white p-8 rounded-[2rem] shadow-lg border text-center">
            <div class="relative flex justify-center mb-8">

                <img :src="'/images/' + currentQuestion.image"
                    class="w-72 object-contain">

                <button
                    @click="playObjectSound()"
                    class="absolute top-0 right-0 bg-blue-500 hover:bg-blue-600 text-white w-12 h-12 rounded-full shadow-lg font-bold">
                    🔊
                </button>

            </div>
            <h2 class="text-3xl font-bold mb-8" x-text="currentQuestion.question || 'What is this?'"></h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <template x-for="option in currentQuestion.options" :key="option">
                    <button @click="handleAnswer(option)" 
                            class="border-2 p-4 rounded-2xl text-xl font-semibold hover:bg-blue-50 transition" 
                            x-text="option"></button>
                </template>
            </div>
        </div>
    </div>

    <div x-show="showPopup" 
         x-transition
         class="fixed bottom-0 left-0 right-0 p-6 text-center text-2xl font-bold z-50 shadow-2xl"
         :class="isCorrect ? 'bg-[#A3D953] text-white' : 'bg-[#FFB3B3] text-red-600'">
        <span x-text="popupMessage"></span>
        <div class="text-lg mt-1" x-text="'Jawaban: ' + currentQuestion.answer"></div>
    </div>

    <div x-show="showResult" class="max-w-2xl mx-auto p-10 bg-white rounded-3xl shadow-xl text-center mt-10">
        <div class="text-6xl mb-4" x-html="renderStars()"></div>
        <h2 class="text-4xl font-bold text-[#5C5C8A]" x-text="score >= 70 ? 'Luar Biasa!' : 'Tetap Semangat!'"></h2>
        <p class="text-xl my-4">Kamu berhasil mendapatkan score:</p>
        <p class="text-7xl font-bold text-[#FF85A2]" x-text="score"></p>
        
        <div class="flex gap-4 justify-center my-6">
            <div class="p-4 border rounded-xl w-32"><p class="text-3xl font-bold text-green-500" x-text="correctCount"></p><p>benar</p></div>
            <div class="p-4 border rounded-xl w-32"><p class="text-3xl font-bold text-red-500" x-text="wrongCount"></p><p>salah</p></div>
        </div>
        
        <div class="flex gap-4 justify-center">
    <button @click="restartLevel()" class="px-8 py-2 border-2 border-blue-400 rounded-full text-blue-500 font-bold">Ulangi</button>
    
    <button @click="nextLevel()" 
            class="px-8 py-2 border-2 border-blue-400 rounded-full text-blue-500 font-bold" 
            x-show="currentLevel < 4">lanjut</button>
            
    <a href="{{ route('dashboard') }}" class="px-8 py-2 border-2 border-blue-400 rounded-full text-blue-500 font-bold">Kembali</a>
</div>
    </div>
</div>

<script src="https://unpkg.com/alpinejs" defer></script>
<script>
function quizData() {
    return {
        currentLevel: 1,
        currentIndex: 0,
        score: 0,
        correctCount: 0,
        wrongCount: 0,
        lives: 3,
        showResult: false,
        showPopup: false,
        isCorrect: true,
        popupMessage: '',
        levels: {
            1: [
                {image: 'apple.png', audio: 'Apple.mp3', answer: 'Apple', options: ['Apple', 'Lemon', 'Mango', 'Grape']},
                {image: 'cherry.png', audio: 'Cherry.mp3', answer: 'Cherry', options: ['Plum', 'Berry', 'Apple', 'Cherry']},
                {image: 'watermelon.png', audio: 'Watermelon.mp3', answer: 'Watermelon', options: ['Melon', 'Watermelon', 'Pumpkin', 'Papaya']},
                {image: 'grape.png', audio: 'Grape.mp3', answer: 'Grape', options: ['Grape', 'Olive', 'Berry', 'Fig']},
                {image: 'guava.png', audio: 'Guava.mp3', answer: 'Guava', options: ['Mango', 'Pear', 'Guava', 'Peach']},
                {image: 'mango.png', audio: 'Mango.mp3', answer: 'Mango', options: ['Banana', 'Mango', 'Orange', 'Papaya']},
                {image: 'papaya.png', audio: 'Papaya.mp3', answer: 'Papaya', options: ['Papaya', 'Melon', 'Mango', 'Guava']},
                {image: 'orange.png', audio: 'Orange.mp3', answer: 'Orange', options: ['Cherry', 'Lemon', 'Apple', 'Orange']},
                {image: 'strawberry.png', audio: 'Strawberry.mp3', answer: 'Strawberry', options: ['Grape', 'Cherry', 'Strawberry', 'Guava']},
                {image: 'tomato.png', audio: 'Tomato.mp3', answer: 'Tomato', options: ['Tomato', 'Apple', 'Cherry', 'Orange']}
            ],
            2: [
                {image: 'Cat.png', audio: 'Cat.mp3', answer: 'Cat', options: ['Cat', 'Dog', 'Mouse', 'Bat']},
                {image: 'Orangutan.png', audio: 'Orangutan.mp3', answer: 'Orangutan', options: ['Monkey', 'Orangutan', 'Gorilla', 'Chimpanzee']},
                {image: 'Dog.png', audio: 'Dog.mp3', answer: 'Dog', options: ['Cat', 'Goat', 'Sheep', 'Dog']},
                {image: 'Chicken.png', audio: 'Chicken.mp3', answer: 'Chicken', options: ['Duck', 'Chicken', 'Goose', 'Turkey']},
                {image: 'Duck.png', audio: 'Duck.mp3', answer: 'Duck', options: ['Duck', 'Chicken', 'Bat', 'Sheep']},
                {image: 'Goat.png', audio: 'Goat.mp3', answer: 'Goat', options: ['Sheep', 'Goat', 'Buffalo', 'Cow']},
                {image: 'Sheep.png', audio: 'Sheep.mp3', answer: 'Sheep', options: ['Goat', 'Dog', 'Mouse', 'Sheep']},
                {image: 'Buffalo.png', audio: 'Buffalo.mp3', answer: 'Buffalo', options: ['Cow', 'Buffalo', 'Goat', 'Sheep']},
                {image: 'Mouse.png', audio: 'Mouse.mp3', answer: 'Mouse', options: ['Cat', 'Bat', 'Mouse', 'Dog']},
                {image: 'Bat.png', audio: 'Bat.mp3', answer: 'Bat', options: ['Bird', 'Bat', 'Mouse', 'Cat']}
           ],
            3: [
                {image: 'Red.png', audio: 'Red.mp3', question: 'What colour is it?', answer: 'Red', options: ['Red', 'Blue', 'Green', 'Yellow']},
                {image: 'Blue.png', audio: 'Blue.mp3', question: 'What colour is it?', answer: 'Blue', options: ['Red', 'Black', 'Green', 'Blue']},
                {image: 'Brown.png', audio: 'Brown.mp3', question: 'What colour is it?', answer: 'Brown', options: ['Brown', 'Blue', 'Green', 'Yellow']},
                {image: 'Yellow.png', audio: 'Yellow.mp3', question: 'What colour is it?', answer: 'Yellow', options: ['Red', 'Blue', 'Green', 'Yellow']},
                {image: 'Black.png', audio: 'Black.mp3', question: 'What colour is it?', answer: 'Black', options: ['Purple', 'Red', 'Black', 'Orange']},
                {image: 'White.png', audio: 'White.mp3', question: 'What colour is it?', answer: 'White', options: ['Black', 'White', 'Purple', 'Green']},
                {image: 'Elephant.png', audio: 'grey.mp3', question: 'What colour is it?', answer: 'Grey', options: ['Black', 'White', 'Purple', 'Grey']},
                {image: 'Grape.png', audio: 'purple.mp3', question: 'What colour is it?', answer: 'Purple', options: ['Black', 'White', 'Purple', 'Green']},
                {image: 'Snake.png', audio: 'green.mp3', question: 'What colour is it?', answer: 'Green', options: ['Green', 'White', 'Purple', 'Yellow']},
                {image: 'Jackfruit.png', audio: 'Yellow.mp3', question: 'What colour is it?', answer: 'Yellow', options: ['Black', 'Yellow', 'Purple', 'Green']},
                {image: 'apple.png', audio: 'Apple.mp3', answer: 'Apple', options: ['Apple', 'Lemon', 'Mango', 'Grape']}
            ],
            4: [
    {image: '5.png', audio: 'six.mp3', question: 'How many Pineapples?', answer: 'Six', options: ['One', 'Six', 'Three', 'Four']},
    {image: '3.png', audio: 'four.mp3', question: 'How many Watermelons?', answer: 'Four', options: ['Two', 'Three', 'Four', 'Five']},
    {image: 'mangga1.png', audio: 'ten.mp3', question: 'How many Mangos?', answer: 'Ten', options: ['Ten', 'Four', 'Five', 'Six']},
    {image: '7.png', audio: 'eight.mp3', question: 'How many Pears?', answer: 'Eight', options: ['Four', 'Five', 'Six', 'Eight']},
    {image: '11.png', audio: 'three.mp3', question: 'How many Strawberrys?', answer: 'Three', options: ['Five', 'Six', 'Seven', 'Three']},
    {image: '4.png', audio: 'five.mp3', question: 'How many Starfruits?', answer: 'Five', options: ['Five', 'Seven', 'Eight', 'Nine']},
    {image: '6.png', audio: 'seven.mp3', question: 'How many Papayas?', answer: 'Seven', options: ['Nine', 'One', 'Seven', 'Ten']},
    {image: '8.png', audio: 'nine.mp3', question: 'How many Melons?', answer: 'Nine', options: ['Eight', 'Nine', 'Ten', 'One']},
    {image: 'Apple.png', audio: 'one.mp3', question: 'How many apple?', answer: 'One', options: ['Nine', 'Ten', 'One', 'Two']},
    {image: '22.png', audio: 'two.mp3', question: 'How many Tomatos?', answer: 'Two', options: ['Ten', 'One', 'Two', 'Three']}
]
        },
        get currentQuestion() { return this.levels[this.currentLevel][this.currentIndex] },

        playObjectSound() {
            console.log(this.currentQuestion.audio);

            if(this.currentQuestion.audio) {

                const audio = new Audio('/audio/' + this.currentQuestion.audio);

                audio.play();
            }

        },

        handleAnswer(choice) {

            this.isCorrect = (choice === this.currentQuestion.answer);

            this.popupMessage = this.isCorrect
                ? "Yeay!! Kamu benar +10 Score"
                : "Kamu salah! -10 Score";

            if(this.isCorrect) {

                this.score += 10;
                this.correctCount++;

                const correctAudio = new Audio('/audio/correct.mp3');

                correctAudio.play();

            }

            else {

                this.wrongCount++;

                if(this.lives > 0) {
                    this.lives--;
                }

                const wrongAudio = new Audio('/audio/wrong.wav');

                wrongAudio.play();
            }

            this.showPopup = true;

            setTimeout(() => {

                this.showPopup = false;

                if(this.currentIndex < this.levels[this.currentLevel].length - 1) {

                    this.currentIndex++;

                } else {

                    this.showResult = true;

                    // suara tepuk tangan ketika hasil akhir muncul
                    const applauseAudio = new Audio('/audio/tepuk_tangan.mp3');

                    applauseAudio.play();

                    setTimeout(() => {
                        applauseAudio.pause();
                        applauseAudio.currentTime = 0;
                    }, 5000);
                                        }

            }, 2000);
        },
        restartLevel() { this.currentIndex = 0; this.score = 0; this.correctCount = 0; this.wrongCount = 0; this.lives = 3; this.showResult = false; },
        nextLevel() { this.currentLevel++; this.restartLevel(); },
        renderLives() { return '♥'.repeat(this.lives) + '♡'.repeat(3 - this.lives); },
        renderStars() { return this.score > 80 ? '★★★' : (this.score > 50 ? '★★' : '★'); }
    }
}
</script>
@endsection