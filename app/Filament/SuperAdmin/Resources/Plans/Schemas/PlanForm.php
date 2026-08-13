<?php

namespace App\Filament\SuperAdmin\Resources\Plans\Schemas;

use App\Enums\PlanFeature;
use Filament\Forms\Components\CheckboxList;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Plan Pricing & Limits')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Textarea::make('description')
                            ->rows(2)
                            ->columnSpanFull(),
                        TextInput::make('price_monthly')
                            ->label('Monthly Price ($)')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->default(0.00),
                        TextInput::make('price_yearly')
                            ->label('Yearly Price ($)')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->default(0.00),
                        TextInput::make('max_terminals')
                            ->label('Max Terminals')
                            ->required()
                            ->numeric()
                            ->default(1),
                        TextInput::make('max_orders_per_day')
                            ->label('Max Orders / Day (Blank = Unlimited)')
                            ->numeric(),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])->columns(2),

                Section::make('Feature Gates & Modules')
                    ->description('Select the modules enabled for restaurants on this plan.')
                    ->schema([
                        CheckboxList::make('features')
                            ->options(
                                collect(PlanFeature::cases())
                                    ->mapWithKeys(fn (PlanFeature $feature) => [$feature->value => $feature->label()])
                                    ->toArray()
                            )
                            ->columns(2),
                    ]),
            ]);
    }
}
