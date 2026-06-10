<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function submitScore(Request $request)
    {
        // Validasi input dari form kuis
        $request->validate([
            'kelas' => 'required|integer', // contoh: 3, 4, 5, atau 6
            'skor'  => 'required|integer',
        ]);

        $user = Auth::user();
        $kelas = $request->input('kelas');
        $skorBaru = $request->input('skor');

        // Update skor ke kolom yang sesuai
        // Pastikan kolom ini sudah ada di tabel users
        $kolom = "score_kelas_" . $kelas;
        
        // Simpan hanya jika skor baru lebih besar dari yang lama (Opsional)
        if ($skorBaru > $user->$kolom) {
            $user->$kolom = $skorBaru;
            $user->save();
        }

        return response()->json(['message' => 'Skor berhasil disimpan!']);
    }
}