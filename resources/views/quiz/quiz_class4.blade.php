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
            
            <div x-show="currentLevel !== 4"
     class="relative flex justify-center mb-6">

    <img :src="'/images/' + currentQuestion.image"
         class="w-40 object-contain">

    <button
        @click="playObjectSound()"
        class="absolute top-0 right-0 bg-blue-500 hover:bg-blue-600 text-white w-12 h-12 rounded-full shadow-lg">
        🔊
    </button>

</div>
            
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
                {image: 'Book.png', audio: 'Book.mp3', answer: 'Book', options: ['Book', 'Pen', 'Bag', 'Ruler']},
                {image: 'Pencil.png', audio: 'Pencil.mp3', answer: 'Pencil', options: ['Pen', 'Pencil', 'Eraser', 'Glue']},
                {image: 'Pen.png', audio: 'Pen.mp3', answer: 'Pen', options: ['Pen', 'Pencil', 'Book', 'Bag']},
                {image: 'Eraser.png', audio: 'Eraser.mp3', answer: 'Eraser', options: ['Table', 'Ruler', 'Chair', 'Eraser']},
                {image: 'Bag.png', audio: 'Bag.mp3', answer: 'Bag', options: ['Bag', 'Scissors', 'Glue', 'Book']},
                {image: '71.png', audio: 'Ruler.mp3', answer: 'Ruler', options: ['Pen', 'Pencil', 'Ruler', 'Eraser']},
                {image: 'Chair.png', audio: 'Chair.mp3', answer: 'Chair', options: ['Table', 'Chair', 'Bag', 'Book']},
                {image: 'Table.png', audio: 'Teble.mp3', answer: 'Table', options: ['Chair', 'Glue', 'Scissors', 'Table']},
                {image: 'Scissors.png', audio: 'Scissors.mp3', answer: 'Scissors', options: ['Scissors', 'Ruler', 'Pen', 'Book']},
                {image: 'Glue.png', audio: 'Glue.mp3', answer: 'Glue', options: ['Table', 'Eraser', 'Glue', 'Pencil']}
            ],
            2: [ 
                {image: 'Father.png', audio: 'Father.mp3', answer: 'Father', options: ['Father', 'Mother', 'Brother', 'Uncle']},
                {image: 'Mother.png', audio: 'Mother.mp3', answer: 'Mother', options: ['Father', 'Mother', 'Sister', 'Aunty']},
                {image: 'Brother.png', audio: 'Brother.mp3', answer: 'Brother', options: ['Brother', 'Grandfather', 'Son', 'Daughter']},
                {image: 'Grandmother.png', audio: 'Grandmother.mp3', answer: 'Grandmother', options: ['Sister', 'Mother', 'Grandmother', 'Aunty']},
                {image: 'Grandfather.png', audio: 'Grandfather.mp3', answer: 'Grandfather', options: ['Grandfather', 'Father', 'Brother', 'Uncle']},
                {image: 'Sister.png', audio: 'Sister.mp3', answer: 'Sister', options: ['Son', 'Mother', 'Aunty', 'Sister']},
                {image: 'Uncle.png', audio: 'Uncle.mp3', answer: 'Uncle', options: ['Grandfather', 'Uncle', 'Brother', 'Son']},
                {image: 'Aunty.png', audio: 'Aunty.mp3', answer: 'Aunty', options: ['Aunty', 'Sister', 'Mother', 'Daughter']},
                {image: 'Daughter.png', audio: 'Daughter.mp3', answer: 'Daughter', options: ['Aunty', 'Sister', 'Mother', 'Daughter']},
                {image: 'Son.png', audio: 'Son.mp3', answer: 'Son', options: ['Son', 'Brother', 'Father', 'Uncle']}
            ],
            3: [ 
                {image: 'Head.png', audio: 'Head.mp3', answer: 'Head', options: ['Head', 'Eyes', 'Nose', 'Mouth']},
                {image: 'Eyes.png', audio: 'Eyes.mp3', answer: 'Eyes', options: ['Hand', 'Eyes', 'Hair', 'Ear']},
                {image: 'Nose.png', audio: 'Nose.mp3', answer: 'Nose', options: ['Nose', 'Mouth', 'Finger', 'Leg']},
                {image: 'Mouth.png', audio: 'Mouth.mp3', answer: 'Mouth', options: ['Head', 'Nail', 'Mouth', 'Eyes']},
                {image: 'Hand.png', audio: 'Hand.mp3', answer: 'Hand', options: ['Hand', 'Finger', 'Leg', 'Nail']},
                {image: 'Hair.png', audio: 'Hair.mp3', answer: 'Hair', options: ['Eyes', 'Head', 'Ear', 'Hair']},
                {image: 'Ear.png', audio: 'Ear.mp3', answer: 'Ear', options: ['Mouth', 'Eyes', 'Ear', 'Hand']},
                {image: 'eyebrow1.png', audio: 'eyebrow.mp3', answer: 'Eyebrow', options: ['Finger', 'Hand', 'Eyebrow', 'Leg']},
                {image: 'Leg.png', audio: 'Leg.mp3', answer: 'Leg', options: ['Hand', 'Nail', 'Head', 'Leg']},
                {image: 'nails.png', audio: 'nail.mp3', answer: 'Nail', options: ['Nail', 'Finger', 'Mouth', 'Eyes']}
            ],
            4: [ 
                {audio: 'Good_morning.mp3', answer: 'Good Morning', options: ['Good Night', 'Good Morning', 'Goodbye', 'Thank You']},
                {audio: 'Good_night.mp3', answer: 'Good Night', options: ['Good Morning', 'Goodbye', 'Thank You', 'Good Night']},
                {audio: 'Thank_you.mp3', answer: 'Thank You', options: ['Goodbye', 'Thank You', 'Good Night', 'Hello']},
                {audio: 'Youre_welcome.mp3', answer: 'You\'re Welcome', options: ['Goodbye', 'Sorry', 'You\'re Welcome', 'Good Morning']},
                {audio: 'hello.mp3', answer: 'Hello', options: ['Hello', 'Goodbye', 'Thank You', 'Good Night']},
                {audio: 'Thank_you.mp3', answer: 'Terima kasih', options: ['Maaf', 'Terima kasih', 'Selamat pagi', 'Sampai jumpa']},
                {audio: 'Good_morning.mp3', answer: 'Selamat pagi', options: ['Selamat siang', 'Selamat malam', 'Selamat pagi', 'Sampai jumpa']},
                {audio: 'How_are_you.mp3', answer: 'Apa kabar?', options: ['Siapa namamu?', 'Berapa umurmu?', 'Apa kabar?', 'Di mana rumahmu?']},
                {audio: 'Good_bye.mp3', answer: 'Sampai jumpa', options: ['Halo', 'Sampai jumpa', 'Terima kasih', 'Maaf']},
                {audio: 'What_is_your_name.mp3', answer: 'Siapa namamu?', options: ['Berapa umurmu?', 'Di mana rumahmu?', 'Apa hobimu?', 'Siapa namamu?']}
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
        renderStars() { return this.score >= 80 ? '★★★' : (this.score >= 50 ? '★★' : '★'); }
    }
}
</script>
@endsection