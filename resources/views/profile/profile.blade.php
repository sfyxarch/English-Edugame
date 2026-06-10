@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#FDFBF7] p-6">
    <div class="max-w-4xl mx-auto">
        
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-[#0089B6]">{{ $user->name ?? 'Dina Anastasia' }}</h1>
                <p class="text-xl text-[#0089B6]">{{ $user->kelas ?? 'kelas 3' }}</p>

            </div>
            <div class="w-24 h-24 bg-[#A3D953] rounded-full flex items-center justify-center text-white text-4xl">
                👤
            </div>
        </div>

        <h2 class="text-2xl font-bold text-[#5C5C8A] mb-4">Ringkasan</h2>
        <div class="flex gap-8 mb-10">
            <div class="flex items-center gap-3">
                <span class="text-4xl">🔥</span>
                <span class="text-2xl font-bold text-gray-700">{{ $user->streak ?? 0 }} hari</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-4xl">⚡</span>
                <span class="text-2xl font-bold text-gray-700">{{ $user->total_score ?? 200 }} Score</span>
            </div>
        </div>

        <h2 class="text-2xl font-bold text-[#5C5C8A] mb-6">Score Perkelas</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            
            <div class="border-4 border-[#FFB3B3] rounded-3xl p-6 text-center bg-white">
                <h3 class="text-2xl font-bold text-[#FFB3B3] mb-4">Kelas 3</h3>
                <div class="text-5xl mb-4">🥑</div>
                <p class="text-2xl font-bold text-[#FFB3B3]">0 Score</p>
            </div>

            <div class="border-2 border-gray-200 rounded-3xl p-6 text-center bg-gray-50">
                <h3 class="text-2xl font-bold text-gray-400 mb-4">Kelas 4</h3>
                <div class="text-5xl mb-4">📚</div>
                <p class="text-2xl font-bold text-gray-400">Terkunci</p>
            </div>

            <div class="border-2 border-gray-200 rounded-3xl p-6 text-center bg-gray-50">
                <h3 class="text-2xl font-bold text-gray-400 mb-4">Kelas 5</h3>
                <div class="text-5xl mb-4">💬</div>
                <p class="text-2xl font-bold text-gray-400">Terkunci</p>
            </div>

            <div class="border-2 border-gray-200 rounded-3xl p-6 text-center bg-gray-50">
                <h3 class="text-2xl font-bold text-gray-400 mb-4">Kelas 6</h3>
                <div class="text-5xl mb-4">🔠</div>
                <p class="text-2xl font-bold text-gray-400">Terkunci</p>
            </div>
        </div>

        <div class="mt-4 flex gap-4">
            <button onclick="history.back()" class="px-8 py-2 border-2 border-[#87CEFA] text-[#87CEFA] rounded-full font-bold hover:bg-[#87CEFA] hover:text-white transition">kembali</button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-8 py-2 border-2 border-gray-300 text-gray-500 rounded-full font-bold hover:bg-gray-100 transition">Logout</button>
            </form>
        </div>

    </div>
</div>
@endsection