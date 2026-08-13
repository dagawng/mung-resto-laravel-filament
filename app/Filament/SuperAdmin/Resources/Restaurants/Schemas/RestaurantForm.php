<?php

namespace App\Filament\SuperAdmin\Resources\Restaurants\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class RestaurantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Restaurant Details')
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
                        TextInput::make('email')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->tel()
                            ->maxLength(255),
                        Select::make('plan_id')
                            ->label('SaaS Subscription Plan')
                            ->relationship('plan', 'name')
                            ->searchable()
                            ->preload(),
                        Toggle::make('is_active')
                            ->label('Tenant Active Status')
                            ->default(true),
                    ])->columns(2),

                Section::make('Location & Myanmar Regional Settings')
                    ->schema([
                        Textarea::make('address')
                            ->placeholder('e.g. No. 45 Bogyoke Aung San Road')
                            ->rows(2)
                            ->columnSpanFull(),
                        TextInput::make('city')
                            ->placeholder('e.g. Yangon, Mandalay, Myitkyina')
                            ->default('Yangon'),
                        Select::make('state')
                            ->label('State / Region')
                            ->options([
                                'Kachin State' => 'Kachin State',
                                'Kayah State' => 'Kayah State',
                                'Kayin State' => 'Kayin State',
                                'Chin State' => 'Chin State',
                                'Mon State' => 'Mon State',
                                'Rakhine State' => 'Rakhine State',
                                'Shan State' => 'Shan State',
                                'Yangon Region' => 'Yangon Region',
                                'Mandalay Region' => 'Mandalay Region',
                                'Bago Region' => 'Bago Region',
                                'Magway Region' => 'Magway Region',
                                'Sagaing Region' => 'Sagaing Region',
                                'Ayeyarwady Region' => 'Ayeyarwady Region',
                                'Tanintharyi Region' => 'Tanintharyi Region',
                                'Naypyidaw Union Territory' => 'Naypyidaw Union Territory',
                            ])
                            ->searchable()
                            ->default('Yangon Region')
                            ->required(),
                        TextInput::make('zip')
                            ->placeholder('e.g. 11181')
                            ->default('11181'),
                        Select::make('country')
                            ->options([
                                'MM' => 'Myanmar (Burma)',
                                'TH' => 'Thailand',
                                'SG' => 'Singapore',
                                'US' => 'United States',
                            ])
                            ->default('MM')
                            ->required(),
                        Select::make('timezone')
                            ->label('Timezone')
                            ->options([
                                'Asia/Yangon' => 'Asia/Yangon (MMT, UTC+6:30)',
                                'Asia/Bangkok' => 'Asia/Bangkok (ICT, UTC+7:00)',
                                'Asia/Singapore' => 'Asia/Singapore (SGT, UTC+8:00)',
                                'UTC' => 'Coordinated Universal Time (UTC)',
                            ])
                            ->default('Asia/Yangon')
                            ->required(),
                        Select::make('currency')
                            ->label('Default Currency')
                            ->options([
                                'MMK' => 'MMK - Myanmar Kyat (Ks)',
                                'USD' => 'USD - US Dollar ($)',
                                'THB' => 'THB - Thai Baht (฿)',
                                'SGD' => 'SGD - Singapore Dollar (S$)',
                            ])
                            ->default('MMK')
                            ->required(),
                        FileUpload::make('logo')
                            ->image()
                            ->directory('restaurant-logos')
                            ->columnSpanFull(),
                    ])->columns(3),
            ]);
    }
}
