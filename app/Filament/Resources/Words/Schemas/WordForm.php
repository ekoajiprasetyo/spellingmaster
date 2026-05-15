<?php

namespace App\Filament\Resources\Words\Schemas;

use App\Services\GeminiDictionaryService;
use App\Support\TtsRateLimiter;
use Filament\Actions\Action as FormAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;
use Livewire\Component as Livewire;

class WordForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make('Word Details')
                    ->schema([
                        TextInput::make('word')
                            ->label('Word')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('e.g. ephemeral')
                            ->live(debounce: 500)
                            ->columnSpan(1),

                        Select::make('difficulty')
                            ->label('Difficulty Level')
                            ->placeholder('Select an option')
                            ->options([
                                'easy' => 'Easy',
                                'medium' => 'Medium',
                                'hard' => 'Hard',
                            ])
                            ->required()
                            ->columnSpan(1),

                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(2),

                        Textarea::make('definition')
                            ->label('Definition (hint for students)')
                            ->placeholder('Short dictionary-style definition...')
                            ->rows(2)
                            ->nullable()
                            ->hintIcon('heroicon-o-information-circle')
                            ->hintIconTooltip('Use Dictionary asks Gemini to generate a concise definition and contextual example.')
                            ->hintActions([
                                FormAction::make('use_dictionary')
                                    ->label('Use Dictionary')
                                    ->icon('heroicon-m-book-open')
                                    ->color('info')
                                    ->action(function (Get $get, Set $set): void {
                                        $word = trim((string) ($get('word') ?? ''));

                                        if ($word === '') {
                                            Notification::make()
                                                ->title('Enter a word first')
                                                ->warning()
                                                ->send();

                                            return;
                                        }

                                        try {
                                            $entry = app(GeminiDictionaryService::class)->generateForWord($word);

                                            $set('definition', $entry['definition']);
                                            $set('example_sentence', $entry['example']);

                                            Notification::make()
                                                ->title('Gemini dictionary data applied')
                                                ->body('Definition and example sentence were updated.')
                                                ->success()
                                                ->send();
                                        } catch (\Throwable) {
                                            Notification::make()
                                                ->title('Gemini request failed')
                                                ->body('Check the Gemini API key or try again in a moment.')
                                                ->danger()
                                                ->send();
                                        }
                                    }),
                            ])
                            ->columnSpanFull(),

                        Textarea::make('example_sentence')
                            ->label('Example Sentence')
                            ->placeholder('Use the word in a sentence...')
                            ->rows(2)
                            ->nullable()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Fieldset::make('Audio & Publishing')
                    ->schema([
                        TextInput::make('audio_path')
                            ->label('Audio File Path')
                            ->disabled()
                            ->placeholder('Filled automatically after audio generation')
                            ->helperText('Generate audio here after the word details are ready.')
                            ->columnSpan(2),

                        Actions::make([
                            FormAction::make('play_audio')
                                ->label('Play')
                                ->icon('heroicon-o-speaker-wave')
                                ->color('info')
                                ->visible(fn (?Model $record): bool => filled($record?->audio_path))
                                ->action(fn (): null => null)
                                ->extraAttributes(fn (?Model $record): array => filled($record?->audio_path)
                                    ? [
                                        'onclick' => "new Audio('" . $record->audio_url . "').play(); return false;",
                                    ]
                                    : []
                                ),

                            FormAction::make('generate_audio')
                                ->label(fn (?Model $record): string => $record?->audio_path ? 'Regenerate Audio' : 'Generate Audio')
                                ->icon(fn (?Model $record): string => $record?->audio_path ? 'heroicon-o-arrow-path' : 'heroicon-o-musical-note')
                                ->color('warning')
                                ->extraAttributes([
                                    'style' => '--text: #111827; --hover-text: #111827; --dark-text: #ffffff; --dark-hover-text: #ffffff;',
                                ], merge: true)
                                ->requiresConfirmation()
                                ->modalHeading(fn (?Model $record): string => $record?->audio_path ? 'Regenerate Audio?' : 'Generate Audio?')
                                ->modalDescription(fn (?Model $record, string $operation): string => match (true) {
                                    $operation === 'create' => 'The word will be saved first, then audio will be generated and published.',
                                    (bool) $record?->audio_path => 'The existing audio file will be replaced with a fresh generated version.',
                                    default => 'Generate and publish audio for this word now.',
                                })
                                ->action(function (Livewire $livewire): void {
                                    if (TtsRateLimiter::tooManyAttempts('form')) {
                                        Notification::make()
                                            ->title('Rate limit reached')
                                            ->body('Try again in ' . Number::format(TtsRateLimiter::availableIn('form')) . ' seconds.')
                                            ->warning()
                                            ->send();

                                        return;
                                    }

                                    TtsRateLimiter::hit('form');

                                    if (method_exists($livewire, 'generateAudioFromForm')) {
                                        $livewire->generateAudioFromForm();
                                    }
                                }),
                        ])
                            ->columnSpanFull(),

                        Toggle::make('is_published')
                            ->label('Published (visible to students)')
                            ->helperText('This turns on automatically after audio generation succeeds.')
                            ->default(false)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
