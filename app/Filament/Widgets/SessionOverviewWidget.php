<?php

namespace App\Filament\Widgets;

use App\Models\GameSession;
use App\Models\Word;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

class SessionOverviewWidget extends StatsOverviewWidget
{
    protected ?string $heading = 'Session Overview';

    protected ?string $description = 'Quick usage metrics for the public spelling game.';

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $cacheTtl = max(60, (int) config('session-logs.analytics_cache_seconds', 300));

        $stats = Cache::remember("session-overview:{$cacheTtl}", $cacheTtl, function (): array {
            return [
                'totalSessions' => GameSession::count(),
                'completedSessions' => GameSession::whereNotNull('ended_at')->count(),
                'studentsToday' => GameSession::query()
                    ->whereDate('started_at', today())
                    ->distinct()
                    ->count('student_name'),
                'totalWords' => Word::count(),
                'publishedWords' => Word::playable()->count(),
                'sessionsToday' => GameSession::whereDate('started_at', today())->count(),
                'sessionsYesterday' => GameSession::whereDate('started_at', today()->subDay())->count(),
            ];
        });

        $totalSessions = $stats['totalSessions'];
        $completedSessions = $stats['completedSessions'];
        $studentsToday = $stats['studentsToday'];
        $totalWords = $stats['totalWords'];
        $publishedWords = $stats['publishedWords'];
        $sessionsToday = $stats['sessionsToday'];
        $sessionsYesterday = $stats['sessionsYesterday'];
        $sessionTrend = $sessionsToday - $sessionsYesterday;

        return [
            Stat::make('Total Sessions', number_format($totalSessions))
                ->description("{$completedSessions} completed")
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('primary'),

            Stat::make('Total Words', number_format($totalWords))
                ->description("{$publishedWords} playable right now")
                ->descriptionIcon('heroicon-m-book-open')
                ->color('success'),

            Stat::make('Students Today', number_format($studentsToday))
                ->description(($sessionTrend >= 0 ? '+' : '') . $sessionTrend . ' sessions vs yesterday')
                ->descriptionIcon($sessionTrend >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($sessionTrend >= 0 ? 'warning' : 'gray'),
        ];
    }
}
