<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            // foreignId -> otomatis relasi ke topics.id, cascadeOnDelete -> jika topic dihapus, lesson ikut terhapus
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete(); 
            $table->string('title');
            $table->integer('order'); // Urutan lesson
            $table->integer('xp_reward')->default(10);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
