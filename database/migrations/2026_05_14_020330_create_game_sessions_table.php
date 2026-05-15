<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('student_name', 60);
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->enum('mode', ['practice', 'exam'])->default('practice');
            $table->integer('score')->default(0);
            $table->integer('total_words')->default(0);
            $table->integer('correct_count')->default(0);
            $table->integer('best_streak')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();

            $table->index(['category_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_sessions');
    }
};
