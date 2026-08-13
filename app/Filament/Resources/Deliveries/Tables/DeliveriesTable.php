<?php

namespace App\Filament\Resources\Deliveries\Tables;

use App\Enums\DeliveryStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class DeliveriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order.order_number')
                    ->label('Order #')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('driver.name')
                    ->label('Driver')
                    ->placeholder('Unassigned')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof DeliveryStatus ? $state->label() : $state)
                    ->color(fn ($state) => $state instanceof DeliveryStatus ? $state->color() : 'gray')
                    ->sortable(),
                TextColumn::make('distance_km')
                    ->label('Distance')
                    ->formatStateUsing(fn ($state) => $state ? "{$state} km" : '-')
                    ->sortable(),
                TextColumn::make('fee')
                    ->label('Delivery Fee')
                    ->money('USD')
                    ->sortable(),
                TextColumn::make('pickup_at')
                    ->label('Pickup At')
                    ->dateTime('M d, H:i')
                    ->sortable(),
                TextColumn::make('delivered_at')
                    ->label('Delivered At')
                    ->dateTime('M d, H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(DeliveryStatus::class),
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
