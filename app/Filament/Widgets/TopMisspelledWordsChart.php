<?php

namespace App\Filament\Widgets;

use App\Models\SessionAnswer;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class TopMisspelledWordsChart extends ChartWidget
{
    protected ?string $heading = 'Top 10 Words Most Often Misspelled';

    protected ?string $description = 'Based on wrong answers collected across all sessions.';

    protected ?string $maxHeight = '320px';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $cacheTtl = max(60, (int) config('session-logs.analytics_cache_seconds', 300));

        $rows = Cache::remember("top-misspelled-words:v2:{$cacheTtl}", $cacheTtl, function (): array {
            return SessionAnswer::query()
                ->select([
                    'words.word as word',
                    DB::raw('COUNT(session_answers.id) as wrong_count'),
                ])
                ->join('words', 'words.id', '=', 'session_answers.word_id')
                ->where('session_answers.is_correct', false)
                ->groupBy('words.word')
                ->orderByDesc('wrong_count')
                ->limit(10)
                ->get()
                ->map(fn ($row): array => [
                    'word' => strtoupper((string) $row->word),
                    'wrong_count' => (int) $row->wrong_count,
                ])
                ->all();
        });

        return [
            'datasets' => [
                [
                    'label' => 'Wrong answers',
                    'data' => array_column($rows, 'wrong_count'),
                    'backgroundColor' => [
                        '#FF6B6B',
                        '#FF7A66',
                        '#FF8A61',
                        '#FF995C',
                        '#FFA856',
                        '#FFB750',
                        '#FFC64A',
                        '#FFD544',
                        '#FFE43E',
                        '#FFF338',
                    ],
                    'borderRadius' => 8,
                ],
            ],
            'labels' => array_column($rows, 'word'),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'x' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }
}
