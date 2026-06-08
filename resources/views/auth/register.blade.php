@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#FDFBF7]">
    <nav class="flex justify-between items-center p-6 px-12">
        <h1 class="text-3xl font-black text-[#5C5C8A]">EduFun!</h1>
        <div>
            <a href="/login" class="text-blue-500 font-bold mr-6 hover:underline">Login</a>
            <a href="/register" class="bg-blue-500 text-white px-6 py-2 rounded-full font-bold hover:bg-blue-600 transition">Sign Up</a>
        </div>
    </nav>

    <header class="flex items-center justify-between px-12 py-10">
        <div class="w-1/2">
            <h2 class="text-5xl font-black text-[#5C5C8A] mb-4">Selamat datang di EduFun!</h2>
            <p class="text-xl text-gray-600 mb-8">Belajar Bahasa Inggris Jadi Lebih Seru! Latihan kosakata, greeting, melengkapi kalimat, dan menyusun kalimat untuk siswa kelas 3 sampai 6 SD.</p>
            
            <a href="/login" class="block w-64 hover:scale-105 transition-transform">
                <img src="{{ asset('images/mulai sekarang.png') }}" alt="Mulai Sekarang">
            </a>
        </div>
        
        <div class="w-1/2 flex justify-end">
            <img src="{{ asset('images/1.png') }}" alt="Ilustrasi EduFun" class="w-4/5 h-auto">
        </div>
    </header>

    </div>
@endsection