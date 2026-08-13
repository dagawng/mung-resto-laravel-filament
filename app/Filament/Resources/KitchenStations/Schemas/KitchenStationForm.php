<?php

namespace App\Filament\Resources\KitchenStations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KitchenStationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Kitchen Station Setup')
                    ->schema([
                        TextInput::make('name')
                            ->placeholder('e.g. Grill & Fryer, Cold Pantry, Drinks Bar')
                            ->required()
                            ->maxLength(255),
                        Select::make('assigned_categories')
                            ->label('Routed Menu Categories')
                            ->options(fn () => \App\Models\MenuCategory::pluck('name', 'id')->toArray())
                            ->multiple()
                            ->searchable(),
                        TextInput::make('display_order')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_active')
                            ->label('Active Station')
                            ->default(true),
                    ])->columns(2),
            ]);
    }
}
