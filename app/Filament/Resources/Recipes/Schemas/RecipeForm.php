<?php

namespace App\Filament\Resources\Recipes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RecipeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Recipe & Preparation')
                    ->schema([
                        Select::make('menu_item_id')
                            ->label('Menu Item')
                            ->relationship('menuItem', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        TextInput::make('prep_time_minutes')
                            ->label('Prep Time (Minutes)')
                            ->numeric()
                            ->suffix('mins')
                            ->default(5),
                        Textarea::make('instructions')
                            ->label('Preparation & Cooking Instructions')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }
}
