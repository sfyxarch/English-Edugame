<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'option_text',
        'is_correct'
    ];

    // Mengubah tipe data saat ditarik dari database
    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
        ];
    }

    // Relasi balik ke tabel questions
    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
