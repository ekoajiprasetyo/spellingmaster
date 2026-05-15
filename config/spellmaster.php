<?php

return [
    'seo' => [
        'site_name' => env('SPELLMASTER_SITE_NAME', 'SpellMaster'),
        'title' => env('SPELLMASTER_SEO_TITLE', 'SpellMaster | Spelling Bee Practice'),
        'description' => env(
            'SPELLMASTER_SEO_DESCRIPTION',
            'Mobile-first spelling bee practice with natural audio, speech-to-text spelling, and instant score feedback.'
        ),
        'keywords' => env(
            'SPELLMASTER_SEO_KEYWORDS',
            'spelling bee, spelling practice, english vocabulary, speech to text, learning app'
        ),
        'image' => env('SPELLMASTER_SEO_IMAGE', '/spellmaster-og.png'),
        'robots' => env('SPELLMASTER_SEO_ROBOTS', 'index,follow'),
        'theme_color' => env('SPELLMASTER_THEME_COLOR', '#00F5D4'),
    ],

    'audio' => [
        'cache_seconds' => (int) env('SPELLMASTER_AUDIO_CACHE_SECONDS', 604800),
    ],

    'tts' => [
        'max_attempts' => (int) env('SPELLMASTER_TTS_RATE_LIMIT_ATTEMPTS', 20),
        'decay_seconds' => (int) env('SPELLMASTER_TTS_RATE_LIMIT_DECAY', 3600),
    ],
];
