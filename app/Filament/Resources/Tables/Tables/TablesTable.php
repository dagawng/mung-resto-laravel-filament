<?php

namespace App\Filament\Resources\Tables\Tables;

use App\Enums\TableStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TablesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')
                    ->label('Table')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('capacity')
                    ->label('Capacity')
                    ->icon('heroicon-o-user-group')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('section')
                    ->label('Section')
                    ->badge()
                    ->color('info')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof TableStatus ? $state->label() : $state)
                    ->color(fn ($state) => $state instanceof TableStatus ? $state->color() : 'gray')
                    ->sortable(),
                TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(TableStatus::class),
                SelectFilter::make('section')
                    ->options(fn () => \App\Models\Table::query()->distinct()->whereNotNull('section')->pluck('section', 'section')->toArray()),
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
