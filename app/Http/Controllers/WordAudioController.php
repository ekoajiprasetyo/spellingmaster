<?php

namespace App\Http\Controllers;

use App\Models\Word;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class WordAudioController extends Controller
{
    public function __invoke(Word $word): BinaryFileResponse
    {
        abort_unless($word->is_published && $word->audio_status === 'published' && filled($word->audio_path), 404);

        $path = storage_path('app/public/' . ltrim($word->audio_path, '/'));

        abort_unless(File::exists($path), 404);

        $cacheSeconds = max(300, (int) config('spellmaster.audio.cache_seconds', 604800));

        return response()->file($path, [
            'Content-Type' => 'audio/mpeg',
            'Cache-Control' => "public, max-age={$cacheSeconds}, s-maxage={$cacheSeconds}, immutable",
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
