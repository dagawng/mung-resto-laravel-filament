<?php

namespace App\Filament\Resources\InventoryItems\Tables;

use App\Enums\StockMovementType;
use App\Models\StockMovement;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class InventoryItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('category')
                    ->badge()
                    ->color('gray')
                    ->searchable(),
                TextColumn::make('current_stock')
                    ->label('Current Stock')
                    ->formatStateUsing(fn ($record) => "{$record->current_stock} {$record->unit}")
                    ->badge()
                    ->color(fn ($record) => $record->isLowStock() ? 'danger' : 'success')
                    ->sortable(),
                TextColumn::make('reorder_level')
                    ->label('Reorder Level')
                    ->formatStateUsing(fn ($record) => "{$record->reorder_level} {$record->unit}")
                    ->color('gray'),
                TextColumn::make('cost_per_unit')
                    ->label('Cost / Unit')
                    ->money('USD')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),
            ])
            ->filters([
                Filter::make('low_stock')
                    ->label('Low Stock Alert')
                    ->query(fn (Builder $query) => $query->whereColumn('current_stock', '<=', 'reorder_level')),
            ])
            ->defaultSort('name', 'asc')
            ->recordActions([
                EditAction::make(),
                Action::make('adjust_stock')
                    ->label('Adjust Stock')
                    ->icon('heroicon-o-arrows-right-left')
                    ->color('warning')
                    ->schema([
                        Select::make('type')
                            ->options(StockMovementType::class)
                            ->required(),
                        TextInput::make('quantity')
                            ->label('Quantity Difference (+ or -)')
                            ->numeric()
                            ->required(),
                        TextInput::make('reference')
                            ->placeholder('e.g. PO #102, Waste Log')
                            ->maxLength(255),
                        Textarea::make('notes')
                            ->rows(2),
                    ])
                    ->action(function ($record, array $data): void {
                        $qty = (float) $data['quantity'];
                        $record->increment('current_stock', $qty);

                        StockMovement::create([
                            'restaurant_id' => $record->restaurant_id,
                            'inventory_item_id' => $record->id,
                            'type' => $data['type'],
                            'quantity' => $qty,
                            'unit_cost' => $record->cost_per_unit,
                            'reference' => $data['reference'] ?? null,
                            'notes' => $data['notes'] ?? null,
                            'created_by' => auth()->id(),
                        ]);
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
