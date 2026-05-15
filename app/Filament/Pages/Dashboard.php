<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\ExamLeaderboardWidget;
use App\Filament\Widgets\ScoreDistributionByCategoryChart;
use App\Filament\Widgets\SessionOverviewWidget;
use App\Filament\Widgets\TopMisspelledWordsChart;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class Dashboard extends BaseDashboard
{
    // Fix 2: Tambah icon di samping kiri judul Dashboard
    public function getTitle(): string|Htmlable
    {
        return new HtmlString(
            '<span style="display:inline-flex;align-items:center;gap:0.5rem;">'
            . '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:2rem;height:2rem;flex-shrink:0;">'
            . '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />'
            . '</svg>'
            . 'Dashboard'
            . '</span>'
        );
    }

    public function getWidgets(): array
    {
        return [
            SessionOverviewWidget::class,
            ExamLeaderboardWidget::class,
            TopMisspelledWordsChart::class,
            ScoreDistributionByCategoryChart::class,
        ];
    }
}
