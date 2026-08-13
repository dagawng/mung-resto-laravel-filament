<?php

namespace App\Filament\Resources\Reservations\Schemas;

use App\Enums\ReservationStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReservationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Reservation Booking Details')
                    ->schema([
                        Select::make('customer_id')
                            ->label('Customer')
                            ->relationship('customer', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Select::make('table_id')
                            ->label('Assigned Table')
                            ->relationship('table', 'label')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        DatePicker::make('date')
                            ->required()
                            ->default(now()),
                        TimePicker::make('time_start')
                            ->label('Start Time')
                            ->required(),
                        TimePicker::make('time_end')
                            ->label('End Time'),
                        TextInput::make('party_size')
                            ->label('Party Size (Guests)')
                            ->required()
                            ->numeric()
                            ->default(2)
                            ->minValue(1),
                        Select::make('status')
                            ->options(ReservationStatus::class)
                            ->default(ReservationStatus::Pending)
                            ->required(),
                        Textarea::make('notes')
                            ->placeholder('Special requests, seating preferences')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])->columns(3),
            ]);
    }
}
