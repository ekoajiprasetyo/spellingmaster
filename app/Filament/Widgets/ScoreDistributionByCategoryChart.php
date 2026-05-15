<?php

namespace App\Filament\Widgets;

use App\Models\GameSession;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ScoreDistributionByCategoryChart extends ChartWidget
{
    protected ?string $heading = 'Average Score by Category';

    protected ?string $description = 'Completed sessions only, grouped by category.';

    protected ?string $maxHeight = '320px';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $cacheTtl = max(60, (int) config('session-logs.analytics_cache_seconds', 300));

        $rows = Cache::remember("score-distribution-by-category:v2:{$cacheTtl}", $cacheTtl, function (): array {
            return GameSession::query()
                ->select([
                    'categories.name as category_name',
                    DB::raw('AVG(game_sessions.score) as average_score'),
                    DB::raw('COUNT(game_sessions.id) as session_count'),
                ])
                ->join('categories', 'categories.id', '=', 'game_sessions.category_id')
                ->whereNotNull('game_sessions.ended_at')
                ->groupBy('categories.name')
                ->orderByDesc('average_score')
                ->get()
                ->map(fn ($row): array => [
                    'category_name' => (string) $row->category_name,
                    'average_score' => round((float) $row->average_score, 1),
                ])
                ->all();
        });

        return [
            'datasets' => [
                [
                    'label' => 'Average score',
                    'data' => array_column($rows, 'average_score'),
                    'backgroundColor' => '#00C2A8',
                    'borderRadius' => 10,
                ],
            ],
            'labels' => array_column($rows, 'category_name'),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                ],
            ],
        ];
    }
}
