<?php

namespace App\Filament\Resources\Words\Tables;

use App\Filament\Imports\WordImporter;
use App\Models\Word;
use App\Services\TtsService;
use App\Support\TtsRateLimiter;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ImportAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Number;

class WordsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('word')
                    ->label('Word')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('category.name')
                    ->label('Category')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('difficulty')
                    ->label('Level')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'easy' => 'success',
                        'medium' => 'warning',
                        'hard' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state) => ucfirst($state))
                    ->sortable(),

                TextColumn::make('audio_status')
                    ->label('Audio')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'generated' => 'warning',
                        'published' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'pending' => 'Pending',
                        'generated' => 'Generated',
                        'published' => 'Published',
                        default => $state,
                    })
                    ->sortable(),

                ToggleColumn::make('is_published')
                    ->label('Published')
                    ->sortable(),

                TextColumn::make('definition')
                    ->label('Definition')
                    ->limit(40)
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('difficulty')
                    ->label('Difficulty')
                    ->options([
                        'easy' => 'Easy',
                        'medium' => 'Medium',
                        'hard' => 'Hard',
                    ]),

                SelectFilter::make('audio_status')
                    ->label('Audio Status')
                    ->options([
                        'pending' => 'Pending',
                        'published' => 'Published',
                    ]),

                TernaryFilter::make('is_published')
                    ->label('Published')
                    ->trueLabel('Published only')
                    ->falseLabel('Unpublished only'),
            ])
            ->recordActions([
                Action::make('preview_audio')
                    ->label('Preview')
                    ->icon('heroicon-o-speaker-wave')
                    ->color('info')
                    ->visible(fn (Word $record): bool => $record->audio_path !== null)
                    ->action(fn () => null)
                    ->extraAttributes(fn (Word $record): array => [
                        'onclick' => "new Audio('" . $record->audio_url . "').play(); return false;",
                    ]),

                Action::make('generate_tts')
                    ->label(fn (Word $record): string => $record->audio_path ? 'Regenerate Audio' : 'Generate Audio')
                    ->icon(fn (Word $record): string => $record->audio_path ? 'heroicon-o-arrow-path' : 'heroicon-o-musical-note')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading(fn (Word $record): string => $record->audio_path ? 'Regenerate Audio?' : 'Generate Audio')
                    ->modalDescription(fn (Word $record): string => $record->audio_path
                        ? 'The existing audio for "' . $record->word . '" will be replaced.'
                        : 'Generate audio for "' . $record->word . '" with Microsoft Edge Neural TTS?'
                    )
                    ->action(function (Word $record): void {
                        if (TtsRateLimiter::tooManyAttempts('single')) {
                            Notification::make()
                                ->title('Rate limit reached')
                                ->body('Try again in ' . Number::format(TtsRateLimiter::availableIn('single')) . ' seconds.')
                                ->warning()
                                ->send();

                            return;
                        }

                        TtsRateLimiter::hit('single');

                        $tts = new TtsService();
                        $success = $tts->generateForWord($record);

                        if ($success) {
                            Notification::make()
                                ->title('Audio generated and published')
                                ->body('"' . $record->word . '" is ready for students.')
                                ->success()
                                ->send();

                            return;
                        }

                        Notification::make()
                            ->title('TTS generation failed')
                            ->body('Check the server log for more details.')
                            ->danger()
                            ->send();
                    }),

                EditAction::make(),
            ])
            ->toolbarActions([
                CreateAction::make()
                    ->label('New Word')
                    ->icon('heroicon-o-plus-circle'),

                ImportAction::make()
                    ->importer(WordImporter::class)
                    ->label('Import CSV')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->color('gray'),

                BulkActionGroup::make([
                    BulkAction::make('bulk_generate_tts')
                        ->label('Generate Audio (Selected)')
                        ->icon('heroicon-o-musical-note')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->modalHeading('Bulk TTS Generation')
                        ->modalDescription('Generate and publish audio for the selected words using Microsoft Edge Neural TTS. This may take a few minutes.')
                        ->action(function (Collection $records): void {
                            if (TtsRateLimiter::tooManyAttempts('bulk')) {
                                Notification::make()
                                    ->title('Rate limit reached')
                                    ->body('Try bulk generation again in ' . Number::format(TtsRateLimiter::availableIn('bulk')) . ' seconds.')
                                    ->warning()
                                    ->send();

                                return;
                            }

                            TtsRateLimiter::hit('bulk');

                            $tts = new TtsService();
                            $result = $tts->generateBulk($records);

                            Notification::make()
                                ->title('Bulk TTS complete')
                                ->body("{$result['success']} generated and published | {$result['failed']} failed")
                                ->success()
                                ->duration(8000)
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),

                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('word')
            ->striped();
    }
}
