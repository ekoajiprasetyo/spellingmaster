<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Word extends Model
{
    protected $fillable = [
        'category_id',
        'word',
        'difficulty',
        'definition',
        'example_sentence',
        'audio_path',
        'audio_status',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function sessionAnswers(): HasMany
    {
        return $this->hasMany(SessionAnswer::class);
    }

    /**
     * Scope for words ready to play (published with audio).
     */
    public function scopePlayable($query)
    {
        return $query->where('is_published', true)
                     ->where('audio_status', 'published');
    }

    /**
     * Get the audio URL for the word.
     */
    public function getAudioUrlAttribute(): ?string
    {
        if ($this->audio_path) {
            return route('audio.words.show', $this);
        }

        return null;
    }
}
