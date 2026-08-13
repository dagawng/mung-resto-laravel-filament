<?php

namespace App\Filament\SuperAdmin\Resources\Users;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use App\Models\User;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static \UnitEnum|string|null $navigationGroup = 'Security & Audit';

    protected static ?string $title = 'Platform Users & Admins';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User Account Information')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true),
                        TextInput::make('password')
                            ->password()
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->minLength(8),
                        Select::make('restaurant_id')
                            ->label('Assigned Tenant Restaurant')
                            ->relationship('restaurant', 'name')
                            ->searchable()
                            ->nullable(),
                        Toggle::make('is_super_admin')
                            ->label('Platform Super Admin Privilege')
                            ->default(false),
                        Select::make('roles')
                            ->label('RBAC Roles')
                            ->relationship('roles', 'name')
                            ->multiple()
                            ->preload(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                IconColumn::make('is_super_admin')
                    ->label('Super Admin')
                    ->boolean(),
                TextColumn::make('roles.name')
                    ->label('Roles')
                    ->badge()
                    ->color('info'),
                TextColumn::make('restaurant.name')
                    ->label('Restaurant')
                    ->placeholder('Global / Platform')
                    ->badge()
                    ->color('primary'),
                TextColumn::make('created_at')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('is_super_admin')
                    ->options([
                        '1' => 'Super Admins',
                        '0' => 'Regular Users',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\SuperAdmin\Resources\Users\Pages\ListUsers::route('/'),
            'create' => \App\Filament\SuperAdmin\Resources\Users\Pages\CreateUser::route('/create'),
            'edit' => \App\Filament\SuperAdmin\Resources\Users\Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
