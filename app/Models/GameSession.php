<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameSession extends Model
{
    protected $fillable = [
        'student_name',
        'category_id',
        'mode',
        'word_ids',
        'current_index',
        'score',
        'total_words',
        'correct_count',
        'best_streak',
        'started_at',
        'ended_at',
    ];

    protected $casts = [
        'word_ids'   => 'array',
        'started_at' => 'datetime',
        'ended_at'   => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(SessionAnswer::class, 'session_id');
    }

    /**
     * Calculate accuracy percentage.
     */
    public function getAccuracyAttribute(): float
    {
        if ($this->total_words === 0) return 0;
        return round(($this->correct_count / $this->total_words) * 100, 1);
    }

    /**
     * Get wrong answers for session summary.
     */
    public function wrongAnswers(): HasMany
    {
        return $this->hasMany(SessionAnswer::class, 'session_id')
                    ->where('is_correct', false)
                    ->with('word');
    }
}
