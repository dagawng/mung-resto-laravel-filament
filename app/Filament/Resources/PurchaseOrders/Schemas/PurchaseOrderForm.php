<?php

namespace App\Filament\Resources\PurchaseOrders\Schemas;

use App\Enums\PurchaseOrderStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PurchaseOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Purchase Order Information')
                    ->schema([
                        TextInput::make('po_number')
                            ->label('PO Number')
                            ->default(fn () => 'PO-' . strtoupper(Str::random(6)))
                            ->required()
                            ->readOnly(),
                        Select::make('supplier_id')
                            ->label('Supplier Vendor')
                            ->relationship('supplier', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Select::make('status')
                            ->options(PurchaseOrderStatus::class)
                            ->default(PurchaseOrderStatus::Draft)
                            ->required(),
                        DatePicker::make('ordered_at')
                            ->default(now()),
                        DatePicker::make('expected_delivery'),
                        TextInput::make('total')
                            ->label('Total Cost ($)')
                            ->numeric()
                            ->prefix('$')
                            ->default(0.00),
                        Textarea::make('notes')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])->columns(3),
            ]);
    }
}
