<?php

namespace App\Filament\Imports;

use App\Models\Category;
use App\Models\Word;
use Closure;
use Filament\Actions\Imports\Exceptions\RowImportFailedException;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;
use Illuminate\Validation\Rule;

class WordImporter extends Importer
{
    protected static ?string $model = Word::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('word')
                ->requiredMapping()
                ->rules(['required', 'max:100'])
                ->exampleHeader('word')
                ->examples(['elephant', 'photosynthesis'])
                ->label('Word'),

            ImportColumn::make('category_id')
                ->label('Category')
                ->requiredMapping()
                ->guess(['category', 'category_name', 'category id', 'category_id'])
                ->exampleHeader('category')
                ->examples(static::getCategoryExamples())
                ->helperText(static::getCategoryHelperText())
                ->rules([
                    'required',
                    function (string $attribute, mixed $value, Closure $fail): void {
                        if (static::resolveCategoryId($value) === null) {
                            $fail('Category must match an existing category name or ID.');
                        }
                    },
                ])
                ->fillRecordUsing(function (Word $record, string $state): void {
                    $record->category_id = static::resolveCategoryId($state);
                }),

            ImportColumn::make('difficulty')
                ->label('Difficulty')
                ->guess(['difficulty', 'level'])
                ->exampleHeader('difficulty')
                ->examples(['easy', 'hard'])
                ->helperText('Use easy, medium, or hard. Also accepts mudah, sedang, sulit, and 1, 2, 3.')
                ->rules([
                    Rule::in(['easy', 'medium', 'hard', 'mudah', 'sedang', 'sulit', '1', '2', '3']),
                ])
                ->fillRecordUsing(function (Word $record, ?string $state): void {
                    $record->difficulty = static::normalizeDifficulty($state);
                }),

            ImportColumn::make('definition')
                ->label('Definition')
                ->exampleHeader('definition')
                ->examples([
                    'A large mammal with a trunk.',
                    'The process by which plants make food using sunlight.',
                ]),

            ImportColumn::make('example_sentence')
                ->label('Example Sentence')
                ->guess(['example sentence', 'example_sentence', 'sentence'])
                ->exampleHeader('example_sentence')
                ->examples([
                    'The elephant walked slowly across the field.',
                    'Photosynthesis helps plants grow.',
                ]),
        ];
    }

    public function resolveRecord(): Word
    {
        $record = new Word();
        $record->audio_status = 'pending';
        $record->is_published = false;

        return $record;
    }

    protected function beforeCreate(): void
    {
        if (! $this->record instanceof Word) {
            return;
        }

        $duplicateExists = Word::query()
            ->where('category_id', $this->record->category_id)
            ->where('word', $this->normalizeText($this->record->word))
            ->where('difficulty', $this->record->difficulty)
            ->where(function ($query): void {
                $definition = $this->normalizeNullableText($this->record->definition);

                if ($definition === null) {
                    $query->whereNull('definition');

                    return;
                }

                $query->where('definition', $definition);
            })
            ->where(function ($query): void {
                $exampleSentence = $this->normalizeNullableText($this->record->example_sentence);

                if ($exampleSentence === null) {
                    $query->whereNull('example_sentence');

                    return;
                }

                $query->where('example_sentence', $exampleSentence);
            })
            ->exists();

        if ($duplicateExists) {
            throw new RowImportFailedException('Duplicate row skipped: identical word data already exists. Existing data was not changed.');
        }
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $duplicateRowsCount = $import->failedRows()
            ->where('validation_error', 'like', 'Duplicate row skipped:%')
            ->count();

        $failedRowsCount = max($import->getFailedRowsCount() - $duplicateRowsCount, 0);

        $body = 'Word import complete! '
            . Number::format($import->successful_rows) . ' '
            . str('word')->plural($import->successful_rows) . ' imported.';

        if ($duplicateRowsCount) {
            $body .= ' ' . Number::format($duplicateRowsCount) . ' duplicate ' . str('row')->plural($duplicateRowsCount) . ' skipped.';
        }

        if ($failedRowsCount) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed.';
        }

        if ($duplicateRowsCount || $failedRowsCount) {
            $body .= ' Review the failed rows file for details.';
        }

        return $body;
    }

    public function getJobConnection(): ?string
    {
        return 'sync';
    }

    protected static function getCategoryExamples(): array
    {
        $examples = Category::query()
            ->orderBy('name')
            ->limit(2)
            ->pluck('name')
            ->all();

        return filled($examples) ? $examples : ['Animals', 'Science'];
    }

    protected static function getCategoryHelperText(): string
    {
        $categories = Category::query()
            ->orderBy('name')
            ->pluck('name')
            ->all();

        if (blank($categories)) {
            return 'Fill this with the category name, for example: Animals or Science.';
        }

        return 'Fill this with the category name, not the numeric ID. Available categories: ' . implode(', ', $categories) . '.';
    }

    protected static function resolveCategoryId(mixed $value): ?int
    {
        $state = trim((string) $value);

        if ($state === '') {
            return null;
        }

        if (ctype_digit($state)) {
            return Category::query()
                ->whereKey((int) $state)
                ->value('id');
        }

        return Category::query()
            ->whereRaw('LOWER(name) = ?', [strtolower($state)])
            ->value('id');
    }

    protected static function normalizeDifficulty(?string $value): string
    {
        return match (strtolower(trim((string) $value))) {
            'easy', 'mudah', '1' => 'easy',
            'hard', 'sulit', '3' => 'hard',
            default => 'medium',
        };
    }

    protected function normalizeText(?string $value): string
    {
        return trim((string) $value);
    }

    protected function normalizeNullableText(?string $value): ?string
    {
        $normalized = $this->normalizeText($value);

        return $normalized === '' ? null : $normalized;
    }
}
