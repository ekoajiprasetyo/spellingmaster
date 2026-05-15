<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Session analytics cache
    |--------------------------------------------------------------------------
    |
    | Dashboard widgets can reuse cached aggregates for a short time so the
    | admin panel stays responsive even when gameplay traffic grows.
    |
    */
    'analytics_cache_seconds' => (int) env('SESSION_ANALYTICS_CACHE_SECONDS', 300),

    /*
    |--------------------------------------------------------------------------
    | Session log pruning
    |--------------------------------------------------------------------------
    |
    | Pruning is intentionally configurable. Keep it disabled until you are
    | comfortable with the retention policy for detailed gameplay logs.
    |
    */
    'pruning' => [
        'enabled' => (bool) env('SESSION_LOG_PRUNING_ENABLED', false),
        'retention_days' => (int) env('SESSION_LOG_RETENTION_DAYS', 180),
        'run_at' => env('SESSION_LOG_PRUNING_RUN_AT', '03:15'),
        'chunk_size' => (int) env('SESSION_LOG_PRUNING_CHUNK_SIZE', 500),
    ],
];
