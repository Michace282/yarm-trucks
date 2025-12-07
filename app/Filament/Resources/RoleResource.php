<?php

namespace App\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Forms;
use Filament\Tables;
use Spatie\Permission\Models\Role;
use App\Filament\Resources\RoleResource\Pages;

class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $navigationGroup = 'Администрирование';
    protected static ?string $pluralModelLabel = 'Роли';
    protected static ?string $modelLabel = 'Роль';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasRole('admin');
    }

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->required()
                ->unique(ignoreRecord: true)
                ->label('Название роли'),

            Forms\Components\TextInput::make('guard_name')
                ->default('web')
                ->disabled()
                ->label('Guard'),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->recordUrl(null)
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable()->label('ID'),
                Tables\Columns\TextColumn::make('name')->label('Название')->searchable(),
                Tables\Columns\TextColumn::make('guard_name')->label('Guard'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d.m.Y H:i')
                    ->label('Создана'),
            ])
            ->defaultSort('id', 'asc')
            ->actions([
                Tables\Actions\EditAction::make()->label('')
            ->tooltip('Редактировать')
            ->icon('heroicon-o-pencil'),
                Tables\Actions\DeleteAction::make()
            ->label('')
            ->tooltip('Удалить')
            ->icon('heroicon-o-trash')->requiresConfirmation(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListRoles::route('/'),
            'create' => Pages\CreateRole::route('/create'),
            'edit'   => Pages\EditRole::route('/{record}/edit'),
        ];
    }
}