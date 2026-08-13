<?php

namespace App\Filament\Resources\StockMovements\Schemas;

use App\Enums\StockMovementType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StockMovementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Stock Movement Entry')
                    ->schema([
                        Select::make('inventory_item_id')
                            ->label('Inventory Ingredient')
                            ->relationship('inventoryItem', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Select::make('type')
                            ->label('Movement Type')
                            ->options(StockMovementType::class)
                            ->required(),
                        TextInput::make('quantity')
                            ->label('Quantity (+ for addition, - for reduction)')
                            ->numeric()
                            ->required(),
                        TextInput::make('unit_cost')
                            ->label('Unit Cost ($)')
                            ->numeric()
                            ->prefix('$'),
                        TextInput::make('reference')
                            ->placeholder('e.g. PO #1001, Order #102'),
                        Textarea::make('notes')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }
}
