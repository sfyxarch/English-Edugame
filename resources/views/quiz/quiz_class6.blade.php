@extends('layouts.app')

@section('content')
<div id="quiz-app" class="min-h-screen bg-[#FDFBF7] font-sans relative" x-data="quizData()">
    <nav class="bg-[#87CEFA] p-4 flex items-center">
        <a href="{{ route('dashboard') }}" class="bg-white text-[#FFB3B3] px-4 py-1 rounded-full font-bold shadow-sm">← Keluar</a>
    </nav>

    <div class="max-w-4xl mx-auto p-6" x-show="!showResult">
        <h1 class="text-3xl font-bold text-[#5C5C8A] text-center mb-6" x-text="'Kelas 6 - Level ' + currentLevel"></h1>
        
        <div class="flex justify-between items-center mb-6 max-w-4xl mx-auto px-6">
            <p class="text-2xl font-bold text-[#5C5C8A]" x-text="'Soal ' + (currentIndex + 1) + '-10'"></p>
            <div class="flex gap-2 text-3xl">
                <template x-for="i in 3">
                    <span x-text="i <= lives ? '♥' : '♡'"></span>
                </template>
            </div>
        </div>
        
        <div class="bg-white p-8 rounded-[2rem] shadow-lg border">
            <div class="flex items-center justify-between mb-6">

        <h2 class="text-2xl font-bold text-[#5C5C8A]">
            <span x-text="(currentIndex + 1) + '.'"></span>
            <span x-text="currentLevel == 1 ? ' Susun kata berikut:' : ' ' + currentQuestion.question"></span>
        </h2>

        <button
            x-show="currentLevel === 2"
            @click="playQuestionSound()"
            class="bg-blue-500 hover:bg-blue-600 text-white w-12 h-12 rounded-full shadow-lg">
            🔊
        </button>

    </div>
            
            <div x-show="currentLevel === 1" class="space-y-6">
                <div id="bubble-container" class="flex flex-wrap gap-3 p-4 bg-gray-50 rounded-2xl border-2 border-dashed border-blue-200 min-h-[80px]">
                    <template x-for="(word, index) in shuffledWords" :key="index">
                        <div class="bubble bg-[#87CEFA] text-white px-6 py-3 rounded-full font-bold shadow-md cursor-grab active:cursor-grabbing">
                            <span x-text="word"></span>
                        </div>
                    </template>
                </div>
                <button @click="checkSortedSentence()" class="w-full bg-[#FFB3B3] text-white py-3 rounded-full font-bold hover:bg-red-400">Cek Jawaban</button>
            </div>

            <div x-show="currentLevel === 2" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <template x-for="option in currentQuestion.options" :key="option">
                    <button @click="handleAnswer(option)" class="border-2 p-4 rounded-2xl text-xl font-semibold hover:bg-blue-50 transition text-left" x-text="option"></button>
                </template>
            </div>
        </div>
    </div>

    <div x-show="showPopup" x-transition class="fixed bottom-0 left-0 right-0 p-6 text-center text-2xl font-bold z-50 shadow-2xl"
         :class="isCorrect ? 'bg-[#A3D953] text-white' : 'bg-[#FFB3B3] text-red-600'">
        <span x-text="popupMessage"></span>
    </div>

    <div x-show="showResult" class="max-w-2xl mx-auto p-10 bg-white rounded-3xl shadow-xl text-center mt-10">
        <div class="text-6xl mb-4" x-html="renderStars()"></div>
        <p class="text-7xl font-bold text-[#FF85A2] my-6" x-text="score"></p>
        <div class="flex gap-4 justify-center my-6">
            <div class="p-4 border rounded-xl w-32"><p class="text-3xl font-bold text-green-500" x-text="correctCount"></p><p>benar</p></div>
            <div class="p-4 border rounded-xl w-32"><p class="text-3xl font-bold text-red-500" x-text="wrongCount"></p><p>salah</p></div>
        </div>
        <div class="flex gap-4 justify-center">
    <button @click="restartLevel()" class="px-8 py-2 border-2 border-blue-400 rounded-full text-blue-500 font-bold">Ulangi</button>
    
    <button @click="nextLevel()" x-show="currentLevel === 1" class="px-8 py-2 border-2 border-blue-400 rounded-full text-blue-500 font-bold">
        Lanjut
    </button>
    
    <a href="{{ route('dashboard') }}" class="px-8 py-2 border-2 border-blue-400 rounded-full text-blue-500 font-bold">Kembali</a>
    </div>
</div>

<script src="https://unpkg.com/alpinejs" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
<script>
function quizData() {
    return {
        currentLevel: 1, currentIndex: 0, score: 0, correctCount: 0, wrongCount: 0, lives: 3,
        showResult: false, showPopup: false, isCorrect: true, popupMessage: '', shuffledWords: [],
        levels: {
            1: [{answer: 'This is my book'}, {answer: 'She is my sister'}, {answer: 'I go to school'}, {answer: 'They play football'}, {answer: 'The ball is red'}, {answer: 'He is tall'}, {answer: 'My father is kind'}, {answer: 'The bag is blue'}, {answer: 'I wake up early'}, {answer: 'We study English'}],
            2: [{question: 'When does the person wake up?', audio: '6_1.mp3', answer: '6 o\'clock', options: ['5 o\'clock', '6 o\'clock', '7 o\'clock', '8 o\'clock']}, {question: 'How does the person go to school?', audio: '6_2.mp3', answer: 'Bicycle', options: ['Bus', 'Bicycle', 'Car', 'Train']}, {question: 'I study English every day. Meaning?', audio: '6_3.mp3', answer: 'Saya belajar Bahasa Inggris setiap hari.', options: ['Saya belajar Bahasa Inggris setiap hari.', 'Saya bermain setiap hari.', 'Saya tidur setiap hari.', 'Saya makan setiap hari.']}, {question: 'When does the person eat breakfast?', audio: '6_4.mp3', answer: 'Morning', options: ['Morning', 'Afternoon', 'Evening', 'Night']}, {question: 'I ___ my homework after school.', audio: '6_5.mp3', answer: 'do', options: ['do', 'sleep', 'swim', 'sing']}, {question: 'I ___ to school every day.', audio: '6_6.mp3', answer: 'go', options: ['go', 'sleep', 'drink', 'eat']}, {question: 'What does the person do?', audio: '6_7.mp3', answer: 'Play football', options: ['Sleep', 'Study', 'Play football', 'Read']}, {question: 'What time does the person sleep?', audio: '6_8.mp3', answer: '9 o\'clock', options: ['7 o\'clock', '8 o\'clock', '9 o\'clock', '10 o\'clock']}, {question: 'Choose the correct sentence:', audio: '6_9.mp3', answer: 'I go to school.', options: ['I go to school.', 'School I go to.', 'Go school I.', 'I school go.']}, {question: 'What does the person read?', audio: '6_10.mp3', answer: 'Book', options: ['Newspaper', 'Magazine', 'Book', 'Letter']}]
        },
        get currentQuestion() { return this.levels[this.currentLevel][this.currentIndex] },
        playQuestionSound() {
            if(this.currentQuestion.audio) {
                const audio = new Audio('/audio/' + this.currentQuestion.audio);
                audio.play();
            }
        },
        init() { this.prepareLevel(); },
        prepareLevel() {
            if (this.currentLevel === 1) {
                let sentence = this.levels[1][this.currentIndex].answer;
                this.shuffledWords = sentence.split(' ').sort(() => Math.random() - 0.5);
                this.$nextTick(() => { new Sortable(document.getElementById('bubble-container'), { animation: 150 }); });
            }
        },
        triggerPopup(correct) {
            this.isCorrect = correct;
            this.popupMessage = correct
                ? "Yeay!! Benar +10"
                : "Salah! -10";
            if(correct) {
                const correctAudio = new Audio('/audio/correct.mp3');
                correctAudio.play();
            } else {
                const wrongAudio = new Audio('/audio/wrong.wav');
                wrongAudio.play();
            }
            this.showPopup = true;
            setTimeout(() => {
                this.showPopup = false;
            }, 1500);
        },
        checkSortedSentence() {
    let user = Array.from(document.querySelectorAll('.bubble span')).map(el => el.innerText).join(' ');
    if (user === this.levels[1][this.currentIndex].answer) {
        this.score += 10; this.correctCount++; this.triggerPopup(true);
        
        if (this.currentIndex < 9) { 
            this.currentIndex++; 
            this.prepareLevel(); 
        } else { 
            // SEBELUMNYA: Langsung pindah ke level 2
            // SEKARANG: Munculkan hasil dulu!
            this.showResult = true; 
            const applauseAudio = new Audio('/audio/tepuk_tangan.mp3');
            applauseAudio.play();
            setTimeout(() => {
                applauseAudio.pause();
                applauseAudio.currentTime = 0;
            }, 5000);
        }
    } else {
        this.lives--; this.triggerPopup(false);
        if(this.lives === 0) this.showResult = true;
    }
},
        handleAnswer(choice) {
            if (choice === this.currentQuestion.answer) {
                this.score += 10; this.correctCount++; this.triggerPopup(true);
            } else {
                this.wrongCount++; this.lives--; this.triggerPopup(false);
            }
            if (this.currentIndex < 9) {
                this.currentIndex++;
            } else {
                this.showResult = true;
                const applauseAudio = new Audio('/audio/tepuk_tangan.mp3');
                applauseAudio.play();
                setTimeout(() => {
                    applauseAudio.pause();
                    applauseAudio.currentTime = 0;
                }, 5000);
            }
            if(this.lives === 0) this.showResult = true;
        },
        nextLevel() { 
    this.currentLevel = 2; 
    this.currentIndex = 0; 
    
    // RESET SKOR & STATUS agar level 2 dimulai dari nol
    this.score = 0;           
    this.correctCount = 0;    
    this.wrongCount = 0;      
    this.lives = 3;           
    
    this.showResult = false; 
    // Tidak perlu prepareLevel() karena Level 2 pakai tombol, bukan bubble
},
        restartLevel() { location.reload(); },
        renderStars() { return this.score >= 80 ? '★★★' : (this.score >= 50 ? '★★' : '★'); }
    }
}
</script>
@endsection