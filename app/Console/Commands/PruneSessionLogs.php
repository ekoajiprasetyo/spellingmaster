<?php

namespace App\Console\Commands;

use App\Models\GameSession;
use App\Models\SessionAnswer;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

class PruneSessionLogs extends Command
{
    protected $signature = 'session-logs:prune
        {--days= : Override retention window in days}
        {--chunk= : Override chunk size}
        {--dry-run : Preview what would be deleted without removing anything}
        {--force : Run even when pruning is disabled in configuration}';

    protected $description = 'Prune old completed gameplay session logs and their cascading answers.';

    public function handle(): int
    {
        $enabled = (bool) config('session-logs.pruning.enabled', false);

        if (! $enabled && ! $this->option('force')) {
            $this->warn('Session log pruning is disabled. Set SESSION_LOG_PRUNING_ENABLED=true or use --force.');

            return self::SUCCESS;
        }

        $retentionDays = max(30, (int) ($this->option('days') ?: config('session-logs.pruning.retention_days', 180)));
        $chunkSize = max(100, (int) ($this->option('chunk') ?: config('session-logs.pruning.chunk_size', 500)));
        $dryRun = (bool) $this->option('dry-run');
        $cutoff = now()->subDays($retentionDays);

        $baseQuery = GameSession::query()
            ->whereNotNull('ended_at')
            ->where('ended_at', '<', $cutoff);

        $sessionCount = (clone $baseQuery)->count();
        $answerCount = SessionAnswer::query()
            ->whereIn('session_id', (clone $baseQuery)->select('id'))
            ->count();

        $this->info("Retention window : {$retentionDays} days");
        $this->info("Cutoff          : {$cutoff->toDateTimeString()}");
        $this->info("Sessions matched: {$sessionCount}");
        $this->info("Answers matched : {$answerCount}");

        if ($sessionCount === 0) {
            $this->comment('Nothing to prune.');

            return self::SUCCESS;
        }

        if ($dryRun) {
            $this->comment('Dry run complete. No rows were deleted.');

            return self::SUCCESS;
        }

        $deletedSessions = 0;

        (clone $baseQuery)
            ->select('id')
            ->orderBy('id')
            ->chunkById($chunkSize, function (Collection $sessions) use (&$deletedSessions): void {
                $ids = $sessions->pluck('id')->all();

                if ($ids === []) {
                    return;
                }

                $deletedSessions += GameSession::query()
                    ->whereIn('id', $ids)
                    ->delete();
            });

        $this->info("Deleted sessions: {$deletedSessions}");
        $this->info('Related session_answers rows were removed by cascading deletes.');

        return self::SUCCESS;
    }
}
