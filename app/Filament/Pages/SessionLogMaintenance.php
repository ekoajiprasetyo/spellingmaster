<?php

namespace App\Filament\Pages;

use App\Models\GameSession;
use App\Models\SessionAnswer;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\HtmlString;
use UnitEnum;

class SessionLogMaintenance extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static ?string $navigationLabel = 'Maintenance';

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::WrenchScrewdriver;

    protected static string|UnitEnum|null $navigationGroup = 'Analytics';

    protected static ?string $navigationParentItem = 'Session Logs';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'Session Log Maintenance';

    protected string $view = 'filament.pages.session-log-maintenance';

    public array $stats = [];

    public string $commandOutput = '';

    public string $lastActionLabel = '';

    public function mount(): void
    {
        $this->refreshStats();
    }

    public function getTitle(): string|Htmlable
    {
        return new HtmlString(
            '<span style="display:inline-flex;align-items:center;gap:0.5rem;">'
            . '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:1.8rem;height:1.8rem;flex-shrink:0;">'
            . '<path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9m-9 6h9m-9 6h9M4.5 6h.008v.008H4.5V6Zm0 6h.008v.008H4.5V12Zm0 6h.008v.008H4.5V18Z" />'
            . '</svg>'
            . 'Session Log Maintenance'
            . '</span>'
        );
    }

    public static function getNavigationBadge(): ?string
    {
        return null;
    }

    public function refreshStats(): void
    {
        $retentionDays = $this->getRetentionDays();
        $cutoff = now()->subDays($retentionDays);

        $baseQuery = GameSession::query()
            ->whereNotNull('ended_at')
            ->where('ended_at', '<', $cutoff);

        $this->stats = [
            'pruningEnabled' => (bool) config('session-logs.pruning.enabled', false),
            'retentionDays' => $retentionDays,
            'runAt' => $this->getRunAt(),
            'chunkSize' => $this->getChunkSize(),
            'cacheSeconds' => $this->getCacheSeconds(),
            'cutoffAt' => $cutoff->format('d M Y H:i'),
            'totalSessions' => GameSession::count(),
            'completedSessions' => GameSession::whereNotNull('ended_at')->count(),
            'inProgressSessions' => GameSession::whereNull('ended_at')->count(),
            'totalAnswers' => SessionAnswer::count(),
            'prunableSessions' => (clone $baseQuery)->count(),
            'prunableAnswers' => SessionAnswer::query()
                ->whereIn('session_id', (clone $baseQuery)->select('id'))
                ->count(),
            'oldestPrunableEndedAt' => optional(
                (clone $baseQuery)->orderBy('ended_at')->value('ended_at')
            )->format('d M Y H:i'),
        ];
    }

    public function runDryRun(): void
    {
        Artisan::call('session-logs:prune', [
            '--days' => $this->getRetentionDays(),
            '--chunk' => $this->getChunkSize(),
            '--dry-run' => true,
            '--force' => true,
        ]);

        $this->commandOutput = trim(Artisan::output());
        $this->lastActionLabel = 'Dry Run Preview';
        $this->refreshStats();

        Notification::make()
            ->title('Dry-run completed')
            ->body('Preview generated from the current retention settings.')
            ->success()
            ->send();
    }

    public function pruneNow(): void
    {
        $this->refreshStats();

        if (($this->stats['prunableSessions'] ?? 0) < 1) {
            Notification::make()
                ->title('Nothing to prune')
                ->body('No completed session logs are older than the current retention window.')
                ->warning()
                ->send();

            return;
        }

        Artisan::call('session-logs:prune', [
            '--days' => $this->getRetentionDays(),
            '--chunk' => $this->getChunkSize(),
            '--force' => true,
        ]);

        $this->commandOutput = trim(Artisan::output());
        $this->lastActionLabel = 'Manual Prune';
        $this->refreshStats();

        Notification::make()
            ->title('Manual prune completed')
            ->body('Old completed session logs were cleaned using the current retention settings.')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('refreshStatsAction')
                ->label('Refresh Stats')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->action(fn () => $this->refreshStats()),

            Action::make('runDryRunAction')
                ->label('Run Dry-Run Preview')
                ->icon('heroicon-o-eye')
                ->color('info')
                ->action(fn () => $this->runDryRun()),

            Action::make('pruneLogsAction')
                ->label('Prune Old Logs Now')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Prune old session logs?')
                ->modalDescription('This permanently deletes completed session logs older than the current retention window. Run the dry-run preview first if you want to review the impact.')
                ->modalSubmitActionLabel('Yes, prune now')
                ->action(fn () => $this->pruneNow()),
        ];
    }

    protected function getViewData(): array
    {
        return [
            'stats' => $this->stats,
        ];
    }

    protected function getRetentionDays(): int
    {
        return max(30, (int) config('session-logs.pruning.retention_days', 180));
    }

    protected function getRunAt(): string
    {
        return (string) config('session-logs.pruning.run_at', '03:15');
    }

    protected function getChunkSize(): int
    {
        return max(100, (int) config('session-logs.pruning.chunk_size', 500));
    }

    protected function getCacheSeconds(): int
    {
        return max(60, (int) config('session-logs.analytics_cache_seconds', 300));
    }
}
