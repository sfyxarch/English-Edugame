@extends('layouts.app')

@section('content')
<div id="quiz-app" class="min-h-screen bg-[#FDFBF7] font-sans relative" x-data="quizData()">
    <nav class="bg-[#87CEFA] p-4 flex items-center">
        <a href="{{ route('dashboard') }}" class="bg-white text-[#FFB3B3] px-4 py-1 rounded-full font-bold shadow-sm">← Keluar</a>
    </nav>

    <div class="max-w-4xl mx-auto p-6" x-show="!showResult">
        <h1 class="text-3xl font-bold text-[#5C5C8A] text-center mb-6">Kelas 5 - Latihan Soal</h1>
        
        <div class="flex justify-between items-center mb-6">
            <p class="text-2xl font-bold text-[#5C5C8A]" x-text="'Soal ' + (currentIndex + 1) + '-10'"></p>
            <div class="flex gap-2 text-3xl text-black-500">
                <template x-for="i in 3">
                    <span x-text="i <= lives ? '♥' : '♡'"></span>
                </template>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2rem] shadow-lg border">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold text-[#5C5C8A]"
                    x-text="(currentIndex + 1) + '. ' + currentQuestion.question">
                </h2>
                <button
                    x-show="currentQuestion.audio"
                    @click="playObjectSound()"
                    class="bg-blue-500 hover:bg-blue-600 text-white w-12 h-12 rounded-full shadow-lg">
                    🔊
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <template x-for="option in currentQuestion.options" :key="option">
                    <button @click="handleAnswer(option)" 
                            class="border-2 p-4 rounded-2xl text-xl font-semibold hover:bg-blue-50 transition text-left" 
                            x-text="option"></button>
                </template>
            </div>
        </div>
    </div>

    <div x-show="showPopup" x-transition 
         class="fixed bottom-0 left-0 right-0 p-6 text-center text-2xl font-bold z-50 shadow-2xl"
         :class="isCorrect ? 'bg-[#A3D953] text-white' : 'bg-[#FFB3B3] text-red-600'">
        <span x-text="popupMessage"></span>
        <div class="text-lg mt-1" x-text="'Jawaban: ' + currentQuestion.answer"></div>
    </div>

    <div x-show="showResult" class="max-w-2xl mx-auto p-10 bg-white rounded-3xl shadow-xl text-center mt-10">
        <div class="text-6xl mb-4 text-black" x-html="renderStars()"></div>
        
        <h2 class="text-4xl font-bold text-[#5C5C8A] mb-2" x-text="score >= 70 ? 'Luar Biasa!' : 'Tetap Semangat!'"></h2>
        
        <p class="text-7xl font-bold text-[#FF85A2] mb-4" x-text="score"></p>
        
        <div class="flex gap-4 justify-center mb-8">
            <div class="p-4 border-2 rounded-2xl w-40">
                <p class="text-4xl font-bold text-green-500" x-text="correctCount"></p>
                <p class="text-gray-500 font-bold">benar</p>
            </div>
            <div class="p-4 border-2 rounded-2xl w-40">
                <p class="text-4xl font-bold text-red-500" x-text="wrongCount"></p>
                <p class="text-gray-500 font-bold">salah</p>
            </div>
        </div>
        
        <div class="flex gap-4 justify-center">
            <button @click="restartLevel()" class="px-10 py-2 border-2 border-blue-400 rounded-full text-blue-500 font-bold hover:bg-blue-50">ulangi</button>
            <a href="{{ route('dashboard') }}" class="px-10 py-2 border-2 border-blue-400 rounded-full text-blue-500 font-bold hover:bg-blue-50">kembali</a>
        </div>
    </div>
</div>

<script src="https://unpkg.com/alpinejs" defer></script>
<script>
function quizData() {
    return {
        currentIndex: 0, 
        score: 0, 
        correctCount: 0, 
        wrongCount: 0, 
        lives: 3,
        showResult: false, 
        showPopup: false, 
        isCorrect: true, 
        popupMessage: '',
        questions: [
            {question: 'my name ___ Budi.', answer: 'is', options: ['am', 'is', 'are', 'be']},
            {question: 'I ___ ten years old.', answer: 'am', options: ['am', 'is', 'are', 'be']},
            {question: 'I go to ___ every morning.', answer: 'school', options: ['school', 'market', 'hospital', 'zoo']},
            {question: 'My father ___ a teacher.', answer: 'is', options: ['am', 'are', 'is', 'be']},
            {question: 'She ___ English every day.', answer: 'studies', options: ['study', 'studies', 'studying', 'studied']},
            {question: 'What is the hobby?', audio: '561.mp3', answer: 'Reading books', options: ['Swimming', 'Singing', 'Reading books', 'Dancing']},
            {question: 'What does the person do?', audio: '571.mp3', answer: 'Studies English', options: ['Plays football', 'Studies English', 'Eats lunch', 'Sleeps']},
            {question: 'What day comes after Monday?', answer: 'Tuesday', options: ['Sunday', 'Wednesday', 'Tuesday', 'Friday']},
            {question: 'How many days are there in a week?', answer: 'Seven', options: ['Five', 'Six', 'Seven', 'Eight']},
            {question: 'How old is the person?', audio: '5101.mp3', answer: 'Ten years old', options: ['Eight years old', 'Nine years old', 'Ten years old', 'Eleven years old']}
        ],
get currentQuestion() {
    return this.questions[this.currentIndex];
},

playObjectSound() {

    console.log(this.currentQuestion.audio);

    if (this.currentQuestion.audio) {

        const audio = new Audio('/audio/' + this.currentQuestion.audio);

        audio.play();
    }

},

handleAnswer(choice) {

    this.isCorrect = (choice === this.currentQuestion.answer);

    this.popupMessage = this.isCorrect
        ? "Yeay!! Kamu benar +10 Score"
        : "Kamu salah! -10 Score";

    if (this.isCorrect) {

        this.score += 10;
        this.correctCount++;

        const correctAudio = new Audio('/audio/correct.mp3');

        correctAudio.play();

    } else {

        this.wrongCount++;

        if (this.lives > 0) {
            this.lives--;
        }

        const wrongAudio = new Audio('/audio/wrong.wav');

        wrongAudio.play();
    }

    this.showPopup = true;

    setTimeout(() => {

        this.showPopup = false;

        if (this.currentIndex < this.questions.length - 1) {

            this.currentIndex++;

        } else {

            this.showResult = true;

            // suara tepuk tangan saat quiz selesai
            const applauseAudio = new Audio('/audio/tepuk_tangan.mp3');

            applauseAudio.play();

            setTimeout(() => {
                applauseAudio.pause();
                applauseAudio.currentTime = 0;
            }, 5000);
        }

    }, 2000);
},
        restartLevel() { 
            this.currentIndex = 0; 
            this.score = 0; 
            this.correctCount = 0;
            this.wrongCount = 0;
            this.lives = 3;
            this.showResult = false; 
        },
        renderStars() {
            if (this.score >= 80) return '★★★';
            if (this.score >= 50) return '★★☆';
            return '★☆☆';
        }
    }
}
</script>
@endsection