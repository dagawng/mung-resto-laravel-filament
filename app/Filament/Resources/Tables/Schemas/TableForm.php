<?php

namespace App\Filament\Resources\Tables\Schemas;

use App\Enums\TableStatus;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TableForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Table Configuration')
                    ->schema([
                        TextInput::make('label')
                            ->label('Table Number / Label')
                            ->placeholder('e.g. Table 1, Patio 4')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('capacity')
                            ->label('Seating Capacity')
                            ->required()
                            ->numeric()
                            ->default(4)
                            ->minValue(1),
                        TextInput::make('section')
                            ->label('Dining Section')
                            ->placeholder('e.g. Main Dining, Terrace, Bar')
                            ->maxLength(255),
                        Select::make('status')
                            ->label('Current Status')
                            ->options(TableStatus::class)
                            ->default(TableStatus::Available)
                            ->required(),
                    ])->columns(2),

                Section::make('Floor Plan Position (Coordinates)')
                    ->schema([
                        TextInput::make('position_x')
                            ->label('Position X (px)')
                            ->numeric()
                            ->default(0),
                        TextInput::make('position_y')
                            ->label('Position Y (px)')
                            ->numeric()
                            ->default(0),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                    ])->columns(3),
            ]);
    }
}
