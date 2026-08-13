<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label('Order #')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof OrderType ? $state->label() : $state)
                    ->icon(fn ($state) => $state instanceof OrderType ? $state->icon() : null)
                    ->color('info')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof OrderStatus ? $state->label() : $state)
                    ->color(fn ($state) => $state instanceof OrderStatus ? $state->color() : 'gray')
                    ->icon(fn ($state) => $state instanceof OrderStatus ? $state->icon() : null)
                    ->sortable(),
                TextColumn::make('table.label')
                    ->label('Table')
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('customer.name')
                    ->label('Customer')
                    ->placeholder('Walk-in')
                    ->searchable(),
                TextColumn::make('total')
                    ->label('Total Amount')
                    ->money('USD')
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('created_at')
                    ->label('Placed At')
                    ->dateTime('M d, H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(OrderStatus::class),
                SelectFilter::make('type')
                    ->options(OrderType::class),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
                Action::make('mark_preparing')
                    ->label('Prepare')
                    ->icon('heroicon-o-fire')
                    ->color('primary')
                    ->visible(fn ($record) => $record->status === OrderStatus::Pending || $record->status === OrderStatus::Confirmed)
                    ->action(fn ($record) => $record->update(['status' => OrderStatus::Preparing])),
                Action::make('mark_ready')
                    ->label('Ready')
                    ->icon('heroicon-o-bell-alert')
                    ->color('success')
                    ->visible(fn ($record) => $record->status === OrderStatus::Preparing)
                    ->action(fn ($record) => $record->update(['status' => OrderStatus::Ready])),
                Action::make('mark_completed')
                    ->label('Complete')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->visible(fn ($record) => $record->status === OrderStatus::Ready || $record->status === OrderStatus::Served || $record->status === OrderStatus::PickedUp || $record->status === OrderStatus::Delivered)
                    ->action(fn ($record) => $record->update(['status' => OrderStatus::Completed])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
