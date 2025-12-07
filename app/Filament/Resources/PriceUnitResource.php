<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PriceUnitResource\Pages;
use App\Filament\Resources\PriceUnitResource\RelationManagers;
use App\Models\PriceUnit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PriceUnitResource extends Resource
{
    protected static ?string $model = PriceUnit::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Администрирование';

    protected static ?string $pluralModelLabel = 'Типы цен';

    protected static ?string $navigationLabel = 'Типы цен';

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
            'index' => Pages\ListPriceUnits::route('/'),
            'create' => Pages\CreatePriceUnit::route('/create'),
            'edit' => Pages\EditPriceUnit::route('/{record}/edit'),
        ];
    }
}
