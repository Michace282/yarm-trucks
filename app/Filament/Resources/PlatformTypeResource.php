<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PlatformTypeResource\Pages;
use App\Filament\Resources\PlatformTypeResource\RelationManagers;
use App\Models\PlatformType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PlatformTypeResource extends Resource
{
    protected static ?string $model = PlatformType::class;

    protected static ?string $navigationLabel = 'Типы платформ';

    protected static ?string $navigationGroup = 'Администрирование';

    protected static ?string $pluralModelLabel = 'Типы платформ';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasRole('admin');
    }

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('Название')->required(),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->recordUrl(null)->columns([
            Tables\Columns\TextColumn::make('id'),
            Tables\Columns\TextColumn::make('name')->label('Название'),
        ])->actions([
        Tables\Actions\EditAction::make()
            ->label('')
            ->tooltip('Редактировать')
            ->icon('heroicon-o-pencil'),
        Tables\Actions\DeleteAction::make()
            ->label('')
            ->tooltip('Удалить')
            ->icon('heroicon-o-trash')
            ->requiresConfirmation()
            ->modalHeading('Удалить груз?')
            ->modalSubheading('Это действие нельзя будет отменить.'),
    ]);;
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPlatformTypes::route('/'),
            'create' => Pages\CreatePlatformType::route('/create'),
            'edit' => Pages\EditPlatformType::route('/{record}/edit'),
        ];
    }
}
