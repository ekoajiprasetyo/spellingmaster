<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Category Name')
                    ->required()
                    ->maxLength(100)
                    ->placeholder('e.g. Animals, Science, Sports')
                    ->columnSpan(1),

                ColorPicker::make('color')
                    ->label('Label Color')
                    ->required()
                    ->default('#00F5D4')
                    ->columnSpan(1),

                Textarea::make('description')
                    ->label('Description')
                    ->placeholder('Brief description of this category...')
                    ->rows(3)
                    ->maxLength(500)
                    ->nullable()
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label('Active (visible on public page)')
                    ->default(true)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}
