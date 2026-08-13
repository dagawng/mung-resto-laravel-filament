<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Customer Profile')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->tel()
                            ->maxLength(255),
                        Textarea::make('allergens')
                            ->placeholder('e.g. Peanut allergy, Gluten intolerance')
                            ->rows(2),
                        Textarea::make('preferences')
                            ->placeholder('e.g. Prefers window table, No ice in drinks')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])->columns(3),
            ]);
    }
}
