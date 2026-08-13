<?php

namespace App\Filament\Resources\StockMovements\Tables;

use App\Enums\StockMovementType;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class StockMovementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('inventoryItem.name')
                    ->label('Ingredient')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof StockMovementType ? $state->label() : $state)
                    ->color(fn ($state) => match ($state) {
                        StockMovementType::Purchase => 'success',
                        StockMovementType::Sale => 'info',
                        StockMovementType::Waste => 'danger',
                        default => 'warning',
                    })
                    ->sortable(),
                TextColumn::make('quantity')
                    ->label('Qty Change')
                    ->formatStateUsing(fn ($record) => ($record->quantity > 0 ? "+{$record->quantity}" : "{$record->quantity}") . " {$record->inventoryItem?->unit}")
                    ->weight('bold')
                    ->color(fn ($record) => $record->quantity > 0 ? 'success' : 'danger')
                    ->sortable(),
                TextColumn::make('reference')
                    ->label('Reference')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Recorded At')
                    ->dateTime('M d, H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options(StockMovementType::class),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
