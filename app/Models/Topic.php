<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Topic extends Model
{
    use HasFactory;

    // 1. Kolom apa saja yang boleh diisi manual secara massal
    protected $fillable = [
        'title', 
        'description', 
        'grade', 
        'icon_path'
    ];

    // 2. Relasi ke tabel lessons
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }
}
