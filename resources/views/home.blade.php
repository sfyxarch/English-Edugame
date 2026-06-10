@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#FDFBF7] font-sans pb-16">
    
    <nav class="flex justify-between items-center p-6 px-12">
        <h1 class="text-3xl font-black text-[#5C5C8A]">EduFun!</h1>
        <div class="flex gap-4">
            <a href="{{ route('login') }}"
   class="border border-transparent px-6 py-2 text-[#5C5C8A] font-bold hover:text-blue-500">
    Login
</a>

<a href="{{ route('register') }}"
   class="bg-[#66B3FF] text-white px-6 py-2 rounded-full font-bold hover:bg-[#58a0e8]">
    Sign Up
</a>
        </div>
    </nav>

    <header class="flex items-center justify-between px-12 py-10 gap-10">
        <div class="w-1/2">
            <h2 class="text-6xl font-black text-[#5C5C8A] mb-6 leading-tight">Selamat datang di EduFun!</h2>
            <p class="text-xl text-gray-600 mb-8 max-w-lg">Belajar Bahasa Inggris Jadi Lebih Seru! Latihan kosakata, greeting, melengkapi kalimat, dan menyusun kalimat untuk siswa kelas 3 sampai kelas 6 SD.</p>
            <a href="/login" class="inline-block bg-[#66B3FF] text-white px-10 py-4 rounded-full font-bold text-lg hover:bg-[#58a0e8] shadow-lg hover:shadow-xl transition-all">MULAI SEKARANG</a>
        </div>
        <div class="w-1/2 flex justify-center">
            <img src="{{ asset('images/1.png') }}" alt="Hero Illustration" class="w-full max-w-md">
        </div>
    </header>

    <section class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 px-6 py-12">
        <div class="border-4 border-orange-400 p-6 rounded-[2rem] flex items-center gap-4 bg-white shadow-sm">
            <img src="{{ asset('images/quiz.png') }}" alt="Quiz" class="w-20">
            <div>
                <h3 class="font-bold text-lg text-[#5C5C8A]">Quiz Interaktif</h3>
                <p class="text-sm text-gray-600">Soal menarik sesuai kelas, dari vocabulary hingga susun kalimat.</p>
            </div>
        </div>
        <div class="border-4 border-red-500 p-6 rounded-[2rem] flex items-center gap-4 bg-white shadow-sm">
            <img src="{{ asset('images/score.png') }}" alt="Score" class="w-20">
            <div>
                <h3 class="font-bold text-lg text-[#5C5C8A]">Score Tersimpan</h3>
                <p class="text-sm text-gray-600">Nilai kamu akan tersimpan aman setelah login.</p>
            </div>
        </div>
        <div class="border-4 border-purple-400 p-6 rounded-[2rem] flex items-center gap-4 bg-white shadow-sm">
            <img src="{{ asset('images/level.png') }}" alt="Level" class="w-20">
            <div>
                <h3 class="font-bold text-lg text-[#5C5C8A]">Level Kelas 3-6</h3>
                <p class="text-sm text-gray-600">Materi dipisah berdasarkan tingkat kelas.</p>
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-6 py-12">
        <h2 class="text-4xl font-bold text-center text-[#5C5C8A] mb-12">Pilih Level Kelasmu!</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-[#FF85A2] p-8 rounded-[2rem] text-white text-center shadow-lg">
                <h3 class="text-3xl font-bold mb-4">Kelas 3</h3>
                <img src="{{ asset('images/kelas3.png') }}" class="w-24 mx-auto mb-4">
                <p>Kosakata: Buah, hewan, warna, dan angka</p>
            </div>
            <div class="bg-[#B5838D] p-8 rounded-[2rem] text-white text-center shadow-lg">
                <h3 class="text-3xl font-bold mb-4">Kelas 4</h3>
                <img src="{{ asset('images/kelas4.png') }}" class="w-24 mx-auto mb-4">
                <p>Alat Tulis, Keluarga, Tubuh dan Greeting</p>
            </div>
            <div class="bg-[#6D9DC5] p-8 rounded-[2rem] text-white text-center shadow-lg">
                <h3 class="text-3xl font-bold mb-4">Kelas 5</h3>
                <img src="{{ asset('images/kelas5.png') }}" class="w-24 mx-auto mb-4">
                <p>Lengkapi kalimat dan pilihan ganda</p>
            </div>
            <div class="bg-[#48C774] p-8 rounded-[2rem] text-white text-center shadow-lg">
                <h3 class="text-3xl font-bold mb-4">Kelas 6</h3>
                <img src="{{ asset('images/kelas6.png') }}" class="w-24 mx-auto mb-4">
                <p>Susun kalimat dan pemahaman teks</p>
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-6 py-16 text-center">
        <h2 class="text-4xl font-bold text-[#5C5C8A] mb-12">Alur Belajar</h2>
        <div class="flex flex-wrap items-center justify-center gap-2 md:gap-4">
            <div class="flex flex-col items-center w-28 md:w-36">
                <img src="{{ asset('images/profile.png') }}" class="w-14 h-14 mb-3">
                <div class="border-2 border-gray-200 p-4 rounded-3xl w-full shadow-md bg-white">
                    <p class="text-[#5C5C8A] font-semibold text-xs">Register atau Login</p>
                </div>
            </div>
            <div class="text-[#66B3FF] text-3xl font-bold">→</div>
            <div class="flex flex-col items-center w-28 md:w-36">
                <img src="{{ asset('images/kelas.png') }}" class="w-14 h-14 mb-3">
                <div class="border-2 border-gray-200 p-4 rounded-3xl w-full shadow-md bg-white">
                    <p class="text-[#5C5C8A] font-semibold text-xs">Pilih Kelas</p>
                </div>
            </div>
            <div class="text-[#66B3FF] text-3xl font-bold">→</div>
            <div class="flex flex-col items-center w-28 md:w-36">
                <img src="{{ asset('images/quizzz.png') }}" class="w-14 h-14 mb-3">
                <div class="border-2 border-gray-200 p-4 rounded-3xl w-full shadow-md bg-white">
                    <p class="text-[#5C5C8A] font-semibold text-xs">Kerjakan Quiz</p>
                </div>
            </div>
            <div class="text-[#66B3FF] text-3xl font-bold">→</div>
            <div class="flex flex-col items-center w-28 md:w-36">
                <img src="{{ asset('images/score.png') }}" class="w-14 h-14 mb-3">
                <div class="border-2 border-gray-200 p-4 rounded-3xl w-full shadow-md bg-white">
                    <p class="text-[#5C5C8A] font-semibold text-xs">Lihat Score</p>
                </div>
            </div>
            <div class="text-[#66B3FF] text-3xl font-bold">→</div>
            <div class="flex flex-col items-center w-28 md:w-36">
                <img src="{{ asset('images/ulangi.png') }}" class="w-14 h-14 mb-3">
                <div class="border-2 border-gray-200 p-4 rounded-3xl w-full shadow-md bg-white">
                    <p class="text-[#5C5C8A] font-semibold text-xs">Ulangi Latihan untuk naik score</p>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-6 py-16 flex flex-col md:flex-row items-center gap-12">
        <div class="w-full md:w-1/2">
            <img src="{{ asset('images/2.png') }}" alt="Belajar Bersama" class="w-full">
        </div>
        <div class="w-full md:w-1/2">
            <h2 class="text-4xl font-bold text-[#5C5C8A] mb-8">Kenapa Belajar Harus di EduFun?</h2>
            <div class="space-y-6">
                <div class="flex items-center gap-4">
                    <div class="bg-pink-100 p-4 rounded-full text-pink-500">
                        <img src="{{ asset('images/img.png') }}" alt="icon" class="w-6 h-6">
                    </div>
                    <div>
                        <p class="text-lg font-bold text-pink-500">Belajar dengan Gambar</p>
                        <p class="text-sm text-gray-600">Memudahkan siswa memahami kosakata baru.</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="bg-yellow-100 p-4 rounded-full text-yellow-500">
                        <img src="{{ asset('images/piala.png') }}" alt="icon" class="w-6 h-6">
                    </div>
                    <div>
                        <p class="text-lg font-bold text-yellow-500">Kumpulkan Score</p>
                        <p class="text-sm text-gray-600">Pantau perkembangan belajar setiap hari.</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="bg-blue-100 p-4 rounded-full text-blue-500">
                        <img src="{{ asset('images/buku.png') }}" alt="icon" class="w-6 h-6">
                    </div>
                    <div>
                        <p class="text-lg font-bold text-blue-500">Materi Sesuai Kelas</p>
                        <p class="text-sm text-gray-600">Disesuaikan dengan kemampuan kelas 3-6 SD.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection