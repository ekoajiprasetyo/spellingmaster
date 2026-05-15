<?php

return [
    /*
    |--------------------------------------------------------------------------
    | TTS Configuration (edge-tts)
    |--------------------------------------------------------------------------
    |
    | SpellMaster uses Microsoft Edge TTS (via edge-tts Python package)
    | to generate natural-sounding audio for spelling bee words.
    | No API key or account required — completely free.
    |
    */

    'python_path' => env('TTS_PYTHON_PATH', 'python'),

    // Voice options: en-US-AriaNeural (female), en-US-GuyNeural (male), etc.
    // See: https://speech.microsoft.com/portal/voicegallery
    'voice' => env('TTS_VOICE', 'en-US-AriaNeural'),

    // Speech rate: -50% (slow) to +50% (fast). Default: +0%
    'rate' => env('TTS_RATE', '+0%'),

    // Pitch: -20Hz to +20Hz. Default: +0Hz
    'pitch' => env('TTS_PITCH', '+0Hz'),
];
