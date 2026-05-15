<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameSession;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportGameSessionsCsvController extends Controller
{
    public function __invoke(): StreamedResponse
    {
        $fileName = 'spellmaster-session-logs-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Session ID',
                'Student Name',
                'Category',
                'Mode',
                'Status',
                'Score',
                'Correct Count',
                'Total Words',
                'Accuracy (%)',
                'Best Streak',
                'Started At',
                'Ended At',
                'Created At',
            ]);

            GameSession::query()
                ->with('category')
                ->orderByDesc('started_at')
                ->chunk(250, function ($sessions) use ($handle): void {
                    foreach ($sessions as $session) {
                        fputcsv($handle, [
                            $session->id,
                            $this->sanitizeForSpreadsheet($session->student_name),
                            $session->category?->name ?? '-',
                            ucfirst($session->mode),
                            $session->ended_at ? 'Completed' : 'In Progress',
                            $session->score,
                            $session->correct_count,
                            $session->total_words,
                            number_format($session->accuracy, 1, '.', ''),
                            $session->best_streak,
                            optional($session->started_at)->format('Y-m-d H:i:s'),
                            optional($session->ended_at)->format('Y-m-d H:i:s'),
                            optional($session->created_at)->format('Y-m-d H:i:s'),
                        ]);
                    }
                });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    protected function sanitizeForSpreadsheet(?string $value): string
    {
        $value ??= '';

        if (in_array(substr($value, 0, 1), ['=', '+', '-', '@'], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
