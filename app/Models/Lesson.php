<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'topic_id', 
        'title', 
        'order', 
        'xp_reward'
    ];

    // Relasi balik ke tabel topics
    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    // Relasi ke tabel questions
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    // Relasi ke tabel UserProgress
    public function progresses()
    {
        return $this->hasMany(UserProgress::class);
    }
}
