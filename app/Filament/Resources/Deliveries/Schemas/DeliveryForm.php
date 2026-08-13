<?php

namespace App\Filament\Resources\Deliveries\Schemas;

use App\Enums\DeliveryStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DeliveryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Delivery Information')
                    ->schema([
                        Select::make('order_id')
                            ->label('Order #')
                            ->relationship('order', 'order_number')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Select::make('driver_id')
                            ->label('Assigned Driver')
                            ->relationship('driver', 'name')
                            ->searchable()
                            ->nullable(),
                        Select::make('status')
                            ->label('Delivery Status')
                            ->options(DeliveryStatus::class)
                            ->default(DeliveryStatus::Pending)
                            ->required(),
                    ])->columns(3),

                Section::make('Timing & Logistics')
                    ->schema([
                        DateTimePicker::make('pickup_at')
                            ->label('Pickup Time'),
                        DateTimePicker::make('delivered_at')
                            ->label('Delivered Time'),
                        TextInput::make('distance_km')
                            ->label('Distance (km)')
                            ->numeric()
                            ->suffix('km'),
                        TextInput::make('fee')
                            ->label('Delivery Fee')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->default(0.00),
                        Textarea::make('delivery_address')
                            ->label('Delivery Address Details')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }
}
