<?php

namespace App\Filament\SuperAdmin\Resources\Roles;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Spatie\Permission\Models\Role;

class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-key';

    protected static \UnitEnum|string|null $navigationGroup = 'Security & Audit';

    protected static ?string $title = 'Roles & Permissions';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Role Definition')
                    ->schema([
                        TextInput::make('name')
                            ->label('Role Name')
                            ->placeholder('e.g. Kitchen Chef, Waitstaff, Delivery Driver')
                            ->required()
                            ->unique(ignoreRecord: true),
                        TextInput::make('guard_name')
                            ->default('web')
                            ->required(),
                    ])->columns(2),

                Section::make('Assigned Permissions')
                    ->schema([
                        CheckboxList::make('permissions')
                            ->relationship('permissions', 'name')
                            ->columns(3),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Role Name')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('permissions_count')
                    ->counts('permissions')
                    ->label('Permissions Count')
                    ->badge()
                    ->color('info'),
                TextColumn::make('created_at')
                    ->date()
                    ->sortable(),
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
            'index' => \App\Filament\SuperAdmin\Resources\Roles\Pages\ListRoles::route('/'),
            'create' => \App\Filament\SuperAdmin\Resources\Roles\Pages\CreateRole::route('/create'),
            'edit' => \App\Filament\SuperAdmin\Resources\Roles\Pages\EditRole::route('/{record}/edit'),
        ];
    }
}
