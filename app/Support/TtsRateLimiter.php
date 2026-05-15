<?php

namespace App\Support;

use Illuminate\Support\Facades\RateLimiter;

class TtsRateLimiter
{
    public static function key(?string $suffix = null): string
    {
        $userId = auth()->id() ?? 'guest';
        $ip = request()->ip() ?: 'unknown';

        $base = "spellmaster:tts:{$userId}:{$ip}";

        return $suffix ? "{$base}:{$suffix}" : $base;
    }

    public static function tooManyAttempts(?string $suffix = null): bool
    {
        return RateLimiter::tooManyAttempts(
            self::key($suffix),
            max(1, (int) config('spellmaster.tts.max_attempts', 20))
        );
    }

    public static function hit(?string $suffix = null): void
    {
        RateLimiter::hit(
            self::key($suffix),
            max(60, (int) config('spellmaster.tts.decay_seconds', 3600))
        );
    }

    public static function availableIn(?string $suffix = null): int
    {
        return RateLimiter::availableIn(self::key($suffix));
    }
}
