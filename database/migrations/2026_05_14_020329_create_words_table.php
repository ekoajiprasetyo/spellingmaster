<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('words', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('word');
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('medium');
            $table->text('definition')->nullable();
            $table->text('example_sentence')->nullable();
            $table->string('audio_path')->nullable();
            $table->enum('audio_status', ['pending', 'generated', 'published'])->default('pending');
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['category_id', 'is_published']);
            $table->index(['difficulty', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('words');
    }
};
