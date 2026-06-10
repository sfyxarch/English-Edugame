@extends('layouts.app')

@section('content')
<div id="quiz-app" class="min-h-screen bg-[#FDFBF7] font-sans relative" x-data="quizData()">
    <nav class="bg-[#87CEFA] p-4 flex items-center">
        <a href="{{ route('dashboard') }}" class="bg-white text-[#FFB3B3] px-4 py-1 rounded-full font-bold shadow-sm">← Keluar</a>
    </nav>

    <div class="max-w-4xl mx-auto p-6" x-show="!showResult">
        <h1 class="text-3xl font-bold text-[#5C5C8A] text-center mb-6" x-text="'Kelas 4 - Level ' + currentLevel"></h1>
        <div class="flex justify-between items-center mb-6">
            <p class="text-2xl font-bold text-[#5C5C8A]" x-text="'Soal ' + (currentIndex + 1) + '-10'"></p>
            <div class="flex gap-2 text-3xl" x-html="renderLives()"></div>
        </div>

        <div class="bg-white p-8 rounded-[2rem] shadow-lg border text-center">
            <div x-show="currentLevel === 4" class="mb-6">
                <button onclick="document.getElementById('quiz-audio').play()" 
                        class="bg-[#87CEFA] text-white p-6 rounded-full hover:bg-blue-400 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072M12 19l9.5-9.5M12 5l-9.5 9.5" />
                    </svg>
                </button>
                <audio id="quiz-audio" :src="'/audio/' + currentQuestion.audio"></audio>
                <p class="mt-2 text-gray-500 italic">Klik ikon untuk mendengar suara</p>
            </div>
            
            <img x-show="currentLevel !== 4" :src="'/images/' + currentQuestion.image" class="w-40 mx-auto mb-6 object-contain">
            
            <h2 class="text-3xl font-bold mb-8" x-text="currentLevel === 4 ? 'What do you hear?' : 'What is this?'"></h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <template x-for="option in currentQuestion.options" :key="option">
                    <button @click="handleAnswer(option)" 
                            class="border-2 p-4 rounded-2xl text-xl font-semibold hover:bg-blue-50 transition" 
                            x-text="option"></button>
                </template>
            </div>
        </div>
    </div>

    <div x-show="showPopup" x-transition class="fixed bottom-0 left-0 right-0 p-6 text-center text-2xl font-bold z-50 shadow-2xl"
         :class="isCorrect ? 'bg-[#A3D953] text-white' : 'bg-[#FFB3B3] text-red-600'">
        <span x-text="popupMessage"></span>
        <div class="text-lg mt-1" x-text="'Jawaban: ' + currentQuestion.answer"></div>
    </div>

    <div x-show="showResult" class="max-w-2xl mx-auto p-10 bg-white rounded-3xl shadow-xl text-center mt-10">
        <div class="text-6xl mb-4" x-html="renderStars()"></div>
        <h2 class="text-4xl font-bold text-[#5C5C8A]" x-text="score >= 70 ? 'Luar Biasa!' : 'Tetap Semangat!'"></h2>
        <p class="text-7xl font-bold text-[#FF85A2]" x-text="score"></p>
        <div class="flex gap-4 justify-center my-6">
            <div class="p-4 border rounded-xl w-32"><p class="text-3xl font-bold text-green-500" x-text="correctCount"></p><p>benar</p></div>
            <div class="p-4 border rounded-xl w-32"><p class="text-3xl font-bold text-red-500" x-text="wrongCount"></p><p>salah</p></div>
        </div>
        <div class="flex gap-4 justify-center">
            <button @click="restartLevel()" class="px-8 py-2 border-2 border-blue-400 rounded-full text-blue-500">ulangi</button>
            <button @click="nextLevel()" class="px-8 py-2 border-2 border-blue-400 rounded-full text-blue-500" x-show="currentLevel < 4">lanjut</button>
            <a href="{{ route('dashboard') }}" class="px-8 py-2 border-2 border-blue-400 rounded-full text-blue-500">kembali</a>
        </div>
    </div>
</div>

<script src="https://unpkg.com/alpinejs" defer></script>
<script>
function quizData() {
    return {
        currentLevel: 1, currentIndex: 0, score: 0, correctCount: 0, wrongCount: 0, lives: 3,
        showResult: false, showPopup: false, isCorrect: true, popupMessage: '',
        levels: {
            1: [ 
                {image: 'Book.png', answer: 'Book', options: ['Book', 'Pen', 'Bag', 'Ruler']},
                {image: 'Pencil.png', answer: 'Pencil', options: ['Pen', 'Pencil', 'Eraser', 'Glue']},
                {image: 'Pen.png', answer: 'Pen', options: ['Pen', 'Pencil', 'Book', 'Bag']},
                {image: 'Eraser.png', answer: 'Eraser', options: ['Table', 'Ruler', 'Chair', 'Eraser']},
                {image: 'Bag.png', answer: 'Bag', options: ['Bag', 'Scissors', 'Glue', 'Book']},
                {image: '71.png', answer: 'Ruler', options: ['Pen', 'Pencil', 'Ruler', 'Eraser']},
                {image: 'Chair.png', answer: 'Chair', options: ['Table', 'Chair', 'Bag', 'Book']},
                {image: 'Table.png', answer: 'Table', options: ['Chair', 'Glue', 'Scissors', 'Table']},
                {image: 'Scissors.png', answer: 'Scissors', options: ['Scissors', 'Ruler', 'Pen', 'Book']},
                {image: 'Glue.png', answer: 'Glue', options: ['Table', 'Eraser', 'Glue', 'Pencil']}
            ],
            2: [ 
                {image: 'Father.png', answer: 'Father', options: ['Father', 'Mother', 'Brother', 'Uncle']},
                {image: 'Mother.png', answer: 'Mother', options: ['Father', 'Mother', 'Sister', 'Aunty']},
                {image: 'Brother.png', answer: 'Brother', options: ['Brother', 'Grandfather', 'Son', 'Daughter']},
                {image: 'Grandmother.png', answer: 'Grandmother', options: ['Sister', 'Mother', 'Grandmother', 'Aunty']},
                {image: 'Grandfather.png', answer: 'Grandfather', options: ['Grandfather', 'Father', 'Brother', 'Uncle']},
                {image: 'Sister.png', answer: 'Sister', options: ['Son', 'Mother', 'Aunty', 'Sister']},
                {image: 'Uncle.png', answer: 'Uncle', options: ['Grandfather', 'Uncle', 'Brother', 'Son']},
                {image: 'Aunty.png', answer: 'Aunty', options: ['Aunty', 'Sister', 'Mother', 'Daughter']},
                {image: 'Daughter.png', answer: 'Daughter', options: ['Aunty', 'Sister', 'Mother', 'Daughter']},
                {image: 'Son.png', answer: 'Son', options: ['Son', 'Brother', 'Father', 'Uncle']}
            ],
            3: [ 
                {image: 'Head.png', answer: 'Head', options: ['Head', 'Eyes', 'Nose', 'Mouth']},
                {image: 'Eyes.png', answer: 'Eyes', options: ['Hand', 'Eyes', 'Hair', 'Ear']},
                {image: 'Nose.png', answer: 'Nose', options: ['Nose', 'Mouth', 'Finger', 'Leg']},
                {image: 'Mouth.png', answer: 'Mouth', options: ['Head', 'Nail', 'Mouth', 'Eyes']},
                {image: 'Hand.png', answer: 'Hand', options: ['Hand', 'Finger', 'Leg', 'Nail']},
                {image: 'Hair.png', answer: 'Hair', options: ['Eyes', 'Head', 'Ear', 'Hair']},
                {image: 'Ear.png', answer: 'Ear', options: ['Mouth', 'Eyes', 'Ear', 'Hand']},
                {image: 'eyebrow1.png', answer: 'Eyebrow', options: ['Finger', 'Hand', 'Eyebrow', 'Leg']},
                {image: 'Leg.png', answer: 'Leg', options: ['Hand', 'Nail', 'Head', 'Leg']},
                {image: 'nails.png', answer: 'Nail', options: ['Nail', 'Finger', 'Mouth', 'Eyes']}
            ],
            4: [ 
                {audio: 'greeting1.mp3', answer: 'Good Morning', options: ['Good Night', 'Good Morning', 'Goodbye', 'Thank You']},
                {audio: 'greeting2.mp3', answer: 'Good Night', options: ['Good Morning', 'Goodbye', 'Thank You', 'Good Night']},
                {audio: 'greeting3.mp3', answer: 'Thank You', options: ['Goodbye', 'Thank You', 'Good Night', 'Hello']},
                {audio: 'greeting4.mp3', answer: 'You\'re Welcome', options: ['Goodbye', 'Sorry', 'You\'re Welcome', 'Good Morning']},
                {audio: 'greeting5.mp3', answer: 'Hello', options: ['Hello', 'Goodbye', 'Thank You', 'Good Night']},
                {audio: 'greeting6.mp3', answer: 'Terima kasih', options: ['Maaf', 'Terima kasih', 'Selamat pagi', 'Sampai jumpa']},
                {audio: 'greeting7.mp3', answer: 'Selamat pagi', options: ['Selamat siang', 'Selamat malam', 'Selamat pagi', 'Sampai jumpa']},
                {audio: 'greeting8.mp3', answer: 'Apa kabar?', options: ['Siapa namamu?', 'Berapa umurmu?', 'Apa kabar?', 'Di mana rumahmu?']},
                {audio: 'greeting9.mp3', answer: 'Sampai jumpa', options: ['Halo', 'Sampai jumpa', 'Terima kasih', 'Maaf']},
                {audio: 'greeting10.mp3', answer: 'Siapa namamu?', options: ['Berapa umurmu?', 'Di mana rumahmu?', 'Apa hobimu?', 'Siapa namamu?']}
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
                if(this.currentIndex < this.levels[this.currentLevel].length - 1) this.currentIndex++;
                else this.showResult = true;
            }, 2000);
        },
        restartLevel() { this.currentIndex = 0; this.score = 0; this.correctCount = 0; this.wrongCount = 0; this.lives = 3; this.showResult = false; },
        nextLevel() { this.currentLevel++; this.restartLevel(); },
        renderLives() { return '♥'.repeat(this.lives) + '♡'.repeat(3 - this.lives); },
        renderStars() { return this.score >= 80 ? '★★★' : (this.score >= 50 ? '★★' : '★'); }
    }
}
</script>
@endsection