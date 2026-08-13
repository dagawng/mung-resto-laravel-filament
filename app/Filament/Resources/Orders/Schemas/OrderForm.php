<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order Information')
                    ->schema([
                        TextInput::make('order_number')
                            ->default(fn () => 'ORD-' . strtoupper(Str::random(6)))
                            ->required()
                            ->readOnly(),
                        Select::make('type')
                            ->label('Order Type')
                            ->options(OrderType::class)
                            ->default(OrderType::DineIn)
                            ->required(),
                        Select::make('status')
                            ->label('Order Status')
                            ->options(OrderStatus::class)
                            ->default(OrderStatus::Pending)
                            ->required(),
                        Select::make('table_id')
                            ->label('Table')
                            ->relationship('table', 'label')
                            ->searchable()
                            ->nullable(),
                        Select::make('customer_id')
                            ->label('Customer')
                            ->relationship('customer', 'name')
                            ->searchable()
                            ->nullable(),
                        Select::make('staff_id')
                            ->label('Assigned Staff')
                            ->relationship('staff', 'name')
                            ->searchable()
                            ->nullable(),
                    ])->columns(3),

                Section::make('Payment & Financials')
                    ->schema([
                        TextInput::make('subtotal')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->default(0.00),
                        TextInput::make('tax')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->default(0.00),
                        TextInput::make('discount')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->default(0.00),
                        TextInput::make('tip')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->default(0.00),
                        TextInput::make('total')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->default(0.00),
                        Textarea::make('notes')
                            ->placeholder('Special instructions, kitchen notes, dietary warnings')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])->columns(3),
            ]);
    }
}
