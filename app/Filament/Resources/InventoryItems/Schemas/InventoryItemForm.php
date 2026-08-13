<?php

namespace App\Filament\Resources\InventoryItems\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class InventoryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ingredient & Item Details')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('sku')
                            ->label('SKU')
                            ->maxLength(255),
                        Select::make('unit')
                            ->options([
                                'kg' => 'Kilogram (kg)',
                                'g' => 'Gram (g)',
                                'liter' => 'Liter (L)',
                                'ml' => 'Milliliter (ml)',
                                'pieces' => 'Pieces (pcs)',
                                'pack' => 'Pack',
                            ])
                            ->default('kg')
                            ->required(),
                        TextInput::make('category')
                            ->placeholder('e.g. Dairy, Produce, Meat, Dry Goods')
                            ->maxLength(255),
                    ])->columns(2),

                Section::make('Stock Levels & Costing')
                    ->schema([
                        TextInput::make('current_stock')
                            ->label('Current Stock Level')
                            ->required()
                            ->numeric()
                            ->default(0),
                        TextInput::make('reorder_level')
                            ->label('Reorder Level (Alert Threshold)')
                            ->required()
                            ->numeric()
                            ->default(10),
                        TextInput::make('cost_per_unit')
                            ->label('Cost Per Unit ($)')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->default(0.00),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])->columns(2),
            ]);
    }
}
