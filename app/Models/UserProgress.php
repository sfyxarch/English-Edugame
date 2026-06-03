<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProgress extends Model
{
    use HasFactory;

    // WAJIB untuk menentukan nama tabel
    protected $table = 'user_progress';

    protected $fillable = [
        'user_id',
        'lesson_id',
        'is_completed',
        'completed_at',
        'score'
    ];

    // Memastikan format tanggal dan boolean terbaca dengan benar
    protected function casts(): array
    {
        return [
            'is_completed' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    // Relasi balik ke tabel users (siapa siswa yang mengerjakan)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi balik ke tabel lessons (sesi apa yang dikerjakan)
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
