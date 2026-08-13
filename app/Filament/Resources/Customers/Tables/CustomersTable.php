<?php

namespace App\Filament\Resources\Customers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CustomersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('email')
                    ->searchable(),
                TextColumn::make('phone')
                    ->searchable(),
                TextColumn::make('total_orders')
                    ->label('Orders')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                TextColumn::make('total_spent')
                    ->label('Total Lifetime Spend')
                    ->money('USD')
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('created_at')
                    ->label('Customer Since')
                    ->date()
                    ->sortable(),
            ])
            ->defaultSort('total_spent', 'desc')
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
