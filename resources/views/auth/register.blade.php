@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-[#FFF8EE] p-4">
    <div class="bg-white rounded-[2rem] shadow-lg flex flex-col md:flex-row w-full max-w-4xl overflow-hidden min-h-[500px]">
        
        <div class="w-full md:w-1/2 bg-white flex items-center justify-center p-8">
            <img src="{{ asset('images/register.png') }}" alt="Ilustrasi EduFun" class="max-w-full h-auto">
        </div>

        <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
            <div class="text-center mb-6">
                <h1 class="text-4xl font-black text-[#5C5C8A]">EduFun!</h1>
                <p class="text-xl font-semibold text-[#66B3FF] mt-1">Buat Akun Baru</p>
            </div>
            @if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <input type="text" name="name" placeholder="Nama Lengkap" 
                        class="w-full px-5 py-3 rounded-full border-2 border-[#A8D8FF] focus:border-[#66B3FF] outline-none transition placeholder-gray-400">
                </div>
                <div class="mb-4">
                    <input type="email" name="email" placeholder="Email" 
                        class="w-full px-5 py-3 rounded-full border-2 border-[#A8D8FF] focus:border-[#66B3FF] outline-none transition placeholder-gray-400">
                </div>
                <div class="mb-4">
    <input type="password" name="password" placeholder="Kata Sandi" 
           class="w-full px-5 py-3 rounded-full border-2 border-[#A8D8FF] focus:border-[#66B3FF] outline-none transition placeholder-gray-400" 
           required>
</div>

<div class="mb-6">
    <input type="password" name="password_confirmation" placeholder="Konfirmasi Kata Sandi" 
           class="w-full px-5 py-3 rounded-full border-2 border-[#A8D8FF] focus:border-[#66B3FF] outline-none transition placeholder-gray-400" 
           required>
</div>
                
                
                <button type="submit" 
                    class="w-full bg-[#66B3FF] text-white py-3 rounded-full font-bold text-lg hover:bg-[#58a0e8] transition shadow-md">
                    Daftar
                </button>
            </form>
            
            <p class="text-center mt-4">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline">Masuk</a>
            </p>
        </div>
    </div>
</div>
@endsection