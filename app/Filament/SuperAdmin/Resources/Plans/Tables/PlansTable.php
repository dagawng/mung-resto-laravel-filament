<?php

namespace App\Filament\SuperAdmin\Resources\Plans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PlansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Plan Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('price_monthly')
                    ->label('Monthly Price')
                    ->money('USD')
                    ->sortable(),
                TextColumn::make('price_yearly')
                    ->label('Yearly Price')
                    ->money('USD')
                    ->sortable(),
                TextColumn::make('max_terminals')
                    ->label('Max Terminals')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('max_orders_per_day')
                    ->label('Max Orders/Day')
                    ->placeholder('Unlimited')
                    ->sortable(),
                TextColumn::make('restaurants_count')
                    ->counts('restaurants')
                    ->label('Active Subscribers')
                    ->badge()
                    ->color('info'),
                IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),
                TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
            ])
            ->defaultSort('sort_order', 'asc')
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
