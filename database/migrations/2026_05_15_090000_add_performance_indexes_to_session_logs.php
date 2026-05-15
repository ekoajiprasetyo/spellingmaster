<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('game_sessions', function (Blueprint $table) {
            $table->index(['started_at'], 'game_sessions_started_at_idx');
            $table->index(['ended_at'], 'game_sessions_ended_at_idx');
            $table->index(['mode', 'category_id', 'ended_at', 'score'], 'game_sessions_mode_category_ended_score_idx');
            $table->index(['mode', 'ended_at', 'started_at'], 'game_sessions_mode_ended_started_idx');
        });

        Schema::table('session_answers', function (Blueprint $table) {
            $table->index(['session_id', 'is_correct'], 'session_answers_session_correct_idx');
            $table->index(['is_correct', 'word_id'], 'session_answers_correct_word_idx');
        });
    }

    public function down(): void
    {
        Schema::table('session_answers', function (Blueprint $table) {
            $table->dropIndex('session_answers_session_correct_idx');
            $table->dropIndex('session_answers_correct_word_idx');
        });

        Schema::table('game_sessions', function (Blueprint $table) {
            $table->dropIndex('game_sessions_started_at_idx');
            $table->dropIndex('game_sessions_ended_at_idx');
            $table->dropIndex('game_sessions_mode_category_ended_score_idx');
            $table->dropIndex('game_sessions_mode_ended_started_idx');
        });
    }
};
