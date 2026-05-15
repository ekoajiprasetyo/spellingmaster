<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('session_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('game_sessions')->cascadeOnDelete();
            $table->foreignId('word_id')->constrained()->cascadeOnDelete();
            $table->string('student_answer')->nullable();
            $table->boolean('is_correct')->default(false);
            $table->integer('play_count')->default(1); // how many times audio was played
            $table->timestamps();

            $table->index(['word_id', 'is_correct']); // for "most failed words" statistics
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_answers');
    }
};
