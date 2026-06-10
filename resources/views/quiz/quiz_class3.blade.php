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
            <img :src="'/images/' + currentQuestion.image" class="w-40 mx-auto mb-6 object-contain">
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
                {image: 'apple.png', answer: 'Apple', options: ['Apple', 'Lemon', 'Mango', 'Grape']},
                {image: 'cherry.png', answer: 'Cherry', options: ['Plum', 'Berry', 'Apple', 'Cherry']},
                {image: 'watermelon.png', answer: 'Watermelon', options: ['Melon', 'Watermelon', 'Pumpkin', 'Papaya']},
                {image: 'grape.png', answer: 'Grape', options: ['Grape', 'Olive', 'Berry', 'Fig']},
                {image: 'guava.png', answer: 'Guava', options: ['Mango', 'Pear', 'Guava', 'Peach']},
                {image: 'mango.png', answer: 'Mango', options: ['Banana', 'Mango', 'Orange', 'Papaya']},
                {image: 'papaya.png', answer: 'Papaya', options: ['Papaya', 'Melon', 'Mango', 'Guava']},
                {image: 'orange.png', answer: 'Orange', options: ['Cherry', 'Lemon', 'Apple', 'Orange']},
                {image: 'strawberry.png', answer: 'Strawberry', options: ['Grape', 'Cherry', 'Strawberry', 'Guava']},
                {image: 'tomato.png', answer: 'Tomato', options: ['Tomato', 'Apple', 'Cherry', 'Orange']}
            ],
            2: [
                {image: 'Cat.png', answer: 'Cat', options: ['Cat', 'Dog', 'Mouse', 'Bat']},
                {image: 'Orangutan.png', answer: 'Orangutan', options: ['Monkey', 'Orangutan', 'Gorilla', 'Chimpanzee']},
                {image: 'Dog.png', answer: 'Dog', options: ['Cat', 'Goat', 'Sheep', 'Dog']},
                {image: 'Chicken.png', answer: 'Chicken', options: ['Duck', 'Chicken', 'Goose', 'Turkey']},
                {image: 'Duck.png', answer: 'Duck', options: ['Duck', 'Chicken', 'Bat', 'Sheep']},
                {image: 'Goat.png', answer: 'Goat', options: ['Sheep', 'Goat', 'Buffalo', 'Cow']},
                {image: 'Sheep.png', answer: 'Sheep', options: ['Goat', 'Dog', 'Mouse', 'Sheep']},
                {image: 'Buffalo.png', answer: 'Buffalo', options: ['Cow', 'Buffalo', 'Goat', 'Sheep']},
                {image: 'Mouse.png', answer: 'Mouse', options: ['Cat', 'Bat', 'Mouse', 'Dog']},
                {image: 'Bat.png', answer: 'Bat', options: ['Bird', 'Bat', 'Mouse', 'Cat']}
            ],
            3: [
                {image: 'Red.png', question: 'What colour is it?', answer: 'Red', options: ['Red', 'Blue', 'Green', 'Yellow']},
                {image: 'Blue.png', question: 'What colour is it?', answer: 'Blue', options: ['Red', 'Black', 'Green', 'Blue']},
                {image: 'Brown.png', question: 'What colour is it?', answer: 'Brown', options: ['Brown', 'Blue', 'Green', 'Yellow']},
                {image: 'Yellow.png', question: 'What colour is it?', answer: 'Yellow', options: ['Red', 'Blue', 'Green', 'Yellow']},
                {image: 'Black.png', question: 'What colour is it?', answer: 'Black', options: ['Purple', 'Red', 'Black', 'Orange']},
                {image: 'White.png', question: 'What colour is it?', answer: 'White', options: ['Black', 'White', 'Purple', 'Green']},
                {image: 'Elephant.png', question: 'What colour is it?', answer: 'Grey', options: ['Black', 'White', 'Purple', 'Grey']},
                {image: 'Grape.png', question: 'What colour is it?', answer: 'Purple', options: ['Black', 'White', 'Purple', 'Green']},
                {image: 'Snake.png', question: 'What colour is it?', answer: 'Green', options: ['Green', 'White', 'Purple', 'Yellow']},
                {image: 'Jackfruit.png', question: 'What colour is it?', answer: 'Yellow', options: ['Black', 'Yellow', 'Purple', 'Green']}
            ],
            4: [
    {image: '1_Apple.png', question: 'How many apples?', answer: 'One', options: ['One', 'Two', 'Three', 'Four']},
    {image: '2_Tomatos.png', question: 'How many apples?', answer: 'Two', options: ['Two', 'Three', 'Four', 'Five']},
    {image: '3_Strawberrys.png', question: 'How many apples?', answer: 'Three', options: ['Three', 'Four', 'Five', 'Six']},
    {image: '4_Watermelons.png', question: 'How many apples?', answer: 'Four', options: ['Four', 'Five', 'Six', 'Seven']},
    {image: '5_Starfruits.png', question: 'How many apples?', answer: 'Five', options: ['Five', 'Six', 'Seven', 'Eight']},
    {image: '6_Pineapples.png', question: 'How many apples?', answer: 'Six', options: ['Six', 'Seven', 'Eight', 'Nine']},
    {image: '7_Papayas.png', question: 'How many apples?', answer: 'Seven', options: ['Seven', 'Eight', 'Nine', 'Ten']},
    {image: '8_Pears.png', question: 'How many apples?', answer: 'Eight', options: ['Eight', 'Nine', 'Ten', 'One']},
    {image: '9_Melons.png', question: 'How many apples?', answer: 'Nine', options: ['Nine', 'Ten', 'One', 'Two']},
    {image: '10_Mangos.png', question: 'How many apples?', answer: 'Ten', options: ['Ten', 'One', 'Two', 'Three']}
]
        },
        get currentQuestion() { return this.levels[this.currentLevel][this.currentIndex] },
        handleAnswer(choice) {
            this.isCorrect = (choice === this.currentQuestion.answer);
            this.popupMessage = this.isCorrect ? "Yeay!! Kamu benar +10 Score" : "Kamu salah! -10 Score";
            
            if(this.isCorrect) { this.score += 10; this.correctCount++; } 
            else { this.wrongCount++; if(this.lives > 0) this.lives--; }

            this.showPopup = true;
            setTimeout(() => {
                this.showPopup = false;
                if(this.currentIndex < this.levels[this.currentLevel].length - 1) {
                    this.currentIndex++;
                } else { this.showResult = true; }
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