<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\GameSession;
use Filament\Widgets\Widget;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ExamLeaderboardWidget extends Widget
{
    protected string $view = 'filament.widgets.exam-leaderboard-widget';

    protected int|string|array $columnSpan = 'full';

    public int|string|null $categoryId = null;

    public function mount(): void
    {
        $this->categoryId = '';
    }

    protected function getViewData(): array
    {
        return [
            'categories' => $this->getCategoryOptions(),
            'leaderboard' => $this->getLeaderboardRows(),
            'selectedCategoryName' => $this->getSelectedCategoryName(),
        ];
    }

    protected function getCategoryOptions(): Collection
    {
        return collect([
            (object) ['id' => '', 'name' => 'All Categories'],
        ])->concat(
            Category::query()
            ->orderBy('name')
            ->get(['id', 'name'])
        );
    }

    protected function getSelectedCategoryName(): string
    {
        if (! $this->categoryId) {
            return 'All Categories';
        }

        return Category::query()
            ->whereKey((int) $this->categoryId)
            ->value('name') ?? 'Unknown Category';
    }

    protected function getLeaderboardRows(): array
    {
        $categoryId = $this->categoryId ? (int) $this->categoryId : 0;

        $query = GameSession::query()
            ->select([
                'student_name',
                DB::raw('MAX(score) as best_score'),
                DB::raw('MAX(best_streak) as best_streak'),
                DB::raw('MAX(correct_count) as best_correct_count'),
                DB::raw('MAX(total_words) as best_total_words'),
                DB::raw('MAX(CASE WHEN total_words = 0 THEN 0 ELSE (correct_count / total_words) * 100 END) as best_accuracy'),
                DB::raw('COUNT(*) as attempts'),
                DB::raw('MAX(started_at) as latest_attempt_at'),
            ])
            ->where('mode', 'exam')
            ->whereNotNull('ended_at')
            ->groupBy('student_name');

        if ($categoryId > 0) {
            $query->where('category_id', $categoryId);
        }

        return $query
            ->orderByDesc('best_score')
            ->orderByDesc('best_accuracy')
            ->orderByDesc('best_streak')
            ->orderBy('student_name')
            ->limit(15)
            ->get()
            ->values()
            ->map(function (GameSession $row, int $index): array {
                return [
                    'rank' => $index + 1,
                    'student_name' => $row->student_name,
                    'best_score' => (int) $row->best_score,
                    'best_streak' => (int) $row->best_streak,
                    'best_correct_count' => (int) $row->best_correct_count,
                    'best_total_words' => (int) $row->best_total_words,
                    'best_accuracy' => round((float) $row->best_accuracy, 1),
                    'attempts' => (int) $row->attempts,
                    'latest_attempt_at' => (string) $row->latest_attempt_at,
                ];
            })
            ->all();
    }
}
