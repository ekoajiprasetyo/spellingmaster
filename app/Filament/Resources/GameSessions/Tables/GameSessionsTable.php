<?php

namespace App\Filament\Resources\GameSessions\Tables;

use App\Models\GameSession;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class GameSessionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student_name')
                    ->label('Student')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('category.name')
                    ->label('Category')
                    ->badge()
                    ->color('info')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('mode')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'exam' ? 'warning' : 'success')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->state(fn (GameSession $record): string => $record->ended_at ? 'Completed' : 'In Progress')
                    ->color(fn (string $state): string => $state === 'Completed' ? 'success' : 'gray'),

                TextColumn::make('score')
                    ->numeric()
                    ->suffix(' pts')
                    ->sortable(),

                TextColumn::make('accuracy')
                    ->label('Accuracy')
                    ->state(fn (GameSession $record): string => number_format($record->accuracy, 1))
                    ->suffix('%')
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderByRaw("
                        CASE
                            WHEN total_words = 0 THEN 0
                            ELSE (correct_count / total_words)
                        END {$direction}
                    ")),

                TextColumn::make('progress')
                    ->label('Correct')
                    ->state(fn (GameSession $record): string => "{$record->correct_count} / {$record->total_words}")
                    ->toggleable(),

                TextColumn::make('best_streak')
                    ->label('Best Streak')
                    ->state(fn (GameSession $record): string => 'x' . $record->best_streak)
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('started_at')
                    ->label('Started')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                TextColumn::make('ended_at')
                    ->label('Ended')
                    ->dateTime('d M Y H:i')
                    ->placeholder('Still running')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('mode')
                    ->options([
                        'practice' => 'Practice',
                        'exam' => 'Exam',
                    ]),

                Filter::make('completed_only')
                    ->label('Completed only')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('ended_at')),

                Filter::make('today')
                    ->label('Started today')
                    ->query(fn (Builder $query): Builder => $query->whereDate('started_at', today())),
            ])
            ->toolbarActions([
                Action::make('export_csv')
                    ->label('Export CSV')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('gray')
                    ->url(route('admin.game-sessions.export')),
            ])
            ->defaultSort('started_at', 'desc')
            ->paginated([10, 25, 50, 100])
            ->striped();
    }
}
