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
        Schema::table('users', function (Blueprint $table) {
            // kolom gamification tabel users
            $table->enum('grade', ['3', '4', '5', '6'])->nullable()->after('password'); // Nullable agar admin tidak wajib diisi
            $table->integer('xp')->default(0)->after('grade');
            $table->integer('streak')->default(0)->after('xp');
            $table->integer('hearts')->default(5)->after('streak');
            $table->timestamp('last_active_at')->nullable()->after('hearts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['grade', 'xp', 'streak', 'hearts', 'last_active_at']);
        });
    }
};
