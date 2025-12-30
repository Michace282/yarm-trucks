<?php
namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Permission\Models\Role;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ForceDeleteAction;
use Filament\Tables\Actions\RestoreAction;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Password;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $pluralModelLabel = 'Пользователи';
    protected static ?string $modelLabel = 'Пользователь';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasRole('admin');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([
            SoftDeletingScope::class,
        ]);
    }
public static function form(Forms\Form $form): Forms\Form
{
    return $form->schema([

        Forms\Components\TextInput::make('email')
            ->required()
            ->email()
            ->label('Email'),

        Forms\Components\TextInput::make('name')
            ->label('Имя')
            ->nullable(),

        Forms\Components\Select::make('org_type')
            ->options([
                'shipper' => 'Отправитель грузов',
                'carrier' => 'Перевозчик',
            ])
            ->label('Тип организации')
            ->nullable(),

        Forms\Components\Select::make('country')
            ->options(array_combine(config('countries.eurasia'), config('countries.eurasia')))
            ->label('Страна')
            ->searchable(),

        Forms\Components\Select::make('status')
            ->options([
                'active' => 'Активен',
                'deactivated' => 'Деактивирован',
            ])
            ->default('active')
            ->required()
            ->label('Статус'),

        Forms\Components\Select::make('roles')
            ->label('Роль')
            ->relationship('roles', 'id')
            ->options(\Spatie\Permission\Models\Role::all()->pluck('name', 'id'))
            ->required()
            ->preload()
            ->searchable(),

        Forms\Components\TextInput::make('password')
            ->label('Пароль')
            ->password()
            ->required(fn (string $context): bool => $context === 'create')
            ->dehydrated(fn ($state) => filled($state))
            ->afterStateHydrated(fn ($component) => $component->state(''))
            ->dehydrateStateUsing(fn ($state) => filled($state) ? bcrypt($state) : null)
            ->maxLength(255)
            ->helperText('Оставьте пустым, если не хотите менять пароль.'),

        # ================================
        # 🔥 КНОПКА "СМЕНИТЬ ПАРОЛЬ"
        # ================================
        Forms\Components\Actions::make([
            Forms\Components\Actions\Action::make('sendResetPasswordEmail')
                ->label('Сменить пароль')
                ->color('warning')
                ->icon('heroicon-o-key')
                ->visible(fn ($record) => filled($record?->email))
                ->requiresConfirmation()
                ->modalHeading('Отправить ссылку для смены пароля?')
                ->modalDescription(fn($record) =>
                    "Мы отправим ссылку на e-mail: {$record->email}")
                ->action(function ($record, $livewire) {

                     Password::sendResetLink(['email' => $record->email]);

                })
        ])->columnSpanFull(),
         Forms\Components\View::make('filament.forms.user-documents-list')
            ->label('Документы пользователя'),

    ]);
}


    public static function table(Tables\Table $table): Tables\Table
    {
 return $table->recordUrl(null)
        ->columns([
   Tables\Columns\TextColumn::make('org_and_name')
    ->label('Организация / Имя')
    ->getStateUsing(function ($record) {
        $org = $record->organization_name ?: '—';
        $name = $record->name ?: '—';

        return "<div style='line-height:1.2'>
                    <strong>{$org}</strong><br>
                    <span style='color:#555'>{$name}</span>
                </div>";
    })
    ->html()
    ->searchable(query: function (Builder $query, string $search) {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('organization_name', 'like', "%{$search}%");
        });
    }),
            Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
            Tables\Columns\TextColumn::make('email')->label('Email')->searchable(),
            Tables\Columns\TextColumn::make('roles.name')->badge()->label('Роль'),
            Tables\Columns\TextColumn::make('org_type')
    ->label('Тип организации')
    ->formatStateUsing(function ($state) {
        return match ($state) {
            'shipper' => 'Отправитель грузов',
            'carrier' => 'Перевозчик',
            default => '—',
        };
    })
    ->badge()
    ->color(fn ($state) => match ($state) {
        'shipper' => 'info',
        'carrier' => 'success',
        default => 'secondary',
    }),
    Tables\Columns\BadgeColumn::make('status')
    ->label('Статус')
    ->colors([
        'success' => 'active',
        'danger' => 'deactivated',
        'warning' => 'deleted', // если хочешь подсветку корзины
    ])
    ->formatStateUsing(function ($state, $record) {
        if ($record->trashed()) {
            return 'В корзине';
        }

        return match ($state) {
            'active' => 'Активен',
            'deactivated' => 'Деактивирован',
            default => '—',
        };
    })
    ->action(
        Tables\Actions\Action::make('toggleStatus')
            ->label('Изменить статус')
            ->requiresConfirmation()
            ->modalHeading('Изменить статус пользователя?')
            ->modalDescription(fn($record) =>
                $record->status === 'active'
                    ? 'Перевести пользователя в статус Деактивирован?'
                    : 'Сделать пользователя Активным?'
            )
            ->action(function ($record) {
                $record->update([
                    'status' => $record->status === 'active' ? 'deactivated' : 'active',
                ]);
            })
    ),
           


            Tables\Columns\TextColumn::make('country')->label('Страна'),
            Tables\Columns\TextColumn::make('created_at')
    ->label('Дата регистрации')
    ->dateTime('d.m.Y H:i') // формат даты
    ->sortable(),
    Tables\Columns\IconColumn::make('resetPassword')
    ->label('Пароль')
    ->state('key') 
    ->icon('heroicon-o-key')
    ->tooltip('Отправить ссылку для смены пароля')
    ->color('warning')
    ->action(
        Tables\Actions\Action::make('sendPasswordReset')
            ->label('Отправить ссылку')
            ->requiresConfirmation()
            ->modalHeading('Отправить ссылку для смены пароля?')
            ->modalDescription(fn($record) =>
                "Ссылка будет отправлена на e-mail: {$record->email}"
            )
            ->action(function ($record) {
               Password::sendResetLink(['email' => $record->email]);

            })
            ->successNotificationTitle('Ссылка на смену пароля отправлена.')
    ),

    Tables\Columns\TextColumn::make('verifyEmailColumn')->label('Email подтверждение')
->formatStateUsing(function ($record){
return view('filament.tables.columns.verify-email-action',compact('record'));
})
->state(true)->disableClick()

        ])
->recordUrl(null)
->recordClasses(function ($record) {
    return $record->trashed() ? 'truck-inactive-100' : ($record->status === 'deactivated'
        ? 'truck-inactive'   // светло-красный фон
        : '');
})
        // 🔍 кастомная фильтрация прямо в шапке
        ->headerActions([

            // Фильтр "Тип организации"
            Action::make('filter_org_type')
                ->label('Тип организации')
                ->button()
                ->color('gray')
                ->view('filament.tables.filters.inline.org_type'),

            // Фильтр "Статус"
            Action::make('filter_status')
                ->label('Статус')
                ->button()
                ->color('gray')
                ->view('filament.tables.filters.inline.status'),

            // Фильтр "Страна"
            Action::make('filter_country')
        ->label('Страна')
        ->button()
        ->color('gray')
        ->view('filament.tables.filters.inline.country', [
            'countries' => \App\Models\User::query()
                ->whereNotNull('country')
                ->where('country', '!=', '')
                ->distinct()
                ->orderBy('country')
                ->pluck('country')
        ]),
        ])

        // 🔄 динамическая фильтрация через modifyQueryUsing
        ->modifyQueryUsing(function (Builder $query) {
            $filters = request()->query();

            if (!empty($filters['org_type'])) {
                $query->where('org_type', $filters['org_type']);
            }

            if (!empty($filters['status'])) {
                $query->where('status', $filters['status']);
            }

            if (!empty($filters['country'])) {
                $query->where('country', $filters['country']);
            }

            return $query;
        })->filters([
    Tables\Filters\SelectFilter::make('status')
        ->label('Статус')
        ->options([
            'active' => 'Активен',
            'deactivated' => 'Деактивирован',
        ]),

    Tables\Filters\SelectFilter::make('org_type')
        ->label('Тип организации')
        ->options([
            'shipper' => 'Отправитель грузов',
            'carrier' => 'Перевозчик',
        ]),

    Tables\Filters\SelectFilter::make('country')
    ->label('Страна')
    ->options(
        User::query()
            ->whereNotNull('country')
            ->distinct()
            ->orderBy('country')
            ->pluck('country', 'country')
            ->toArray()
    ),

    Tables\Filters\SelectFilter::make('roles')
        ->relationship('roles', 'name')
        ->label('Роль'),

    Tables\Filters\TernaryFilter::make('deleted')
        ->label('Удалённые')
        ->queries(
            true: fn ($q) => $q->onlyTrashed(),
            false: fn ($q) => $q->withoutTrashed(),
            blank: fn ($q) => $q
        ),
])

        ->defaultSort('id', 'desc')
->actions([
    // ✉️ Подтвердить e-mail
    Tables\Actions\Action::make('verifyEmail')
        ->label('')
        ->icon('heroicon-o-envelope-open')
        ->color('info')
        ->tooltip('Подтвердить e-mail')
        ->requiresConfirmation()
        ->visible(fn ($record) => is_null($record->email_verified_at))
        ->action(function ($record) {
            $record->forceFill(['email_verified_at' => now()])->save();
        })->extraAttributes([
    'class' => 'opacity-0 pointer-events-none',
])->modalHeading('Подтвердите действие')->modalDescription('Вы уверены что хотите подтвердить email?')


        ->successNotificationTitle('E-mail успешно подтверждён'),
    // ✏️ Редактировать
    Tables\Actions\EditAction::make()
        ->label('') // убираем стандартное слово Edit
        ->icon('heroicon-o-pencil-square')
        ->tooltip('Редактировать'),

    // 🗑️ Мягкое удаление
    Tables\Actions\DeleteAction::make()
        ->label('')
        ->icon('heroicon-o-trash')
        ->color('danger')
        ->tooltip('Удалить')
        ->requiresConfirmation()->modalHeading('Подтвердите действие')->modalSubheading('Вы уверены что хотите удалить?')
        ->visible(fn ($record) => !$record->trashed())
        ->successNotificationTitle('Пользователь перемещён в корзину'),

    // ♻️ Восстановление
    Tables\Actions\RestoreAction::make()
        ->label('')
        ->icon('heroicon-o-arrow-path')
        ->color('gray')
        ->tooltip('Восстановить')
        ->visible(fn ($record) => $record->trashed())
        ->successNotificationTitle('Пользователь восстановлен')->modalHeading('Подтвердите действие')->modalDescription('Вы уверены что хотите восстановить?'),

    // ☠️ Полное удаление
    Tables\Actions\ForceDeleteAction::make()
        ->label('')
        ->icon('heroicon-o-trash')
        ->color('danger')
        ->tooltip('Удалить навсегда')
        ->requiresConfirmation()
        ->visible(fn ($record) => $record->trashed())
        ->modalHeading('Подтвердите действие')->modalDescription('Вы уверены что хотите удалить окончательно?')

        ->successNotificationTitle('Пользователь удалён окончательно'),

    
]) ->actionsColumnLabel('Редактирование')

        ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit'   => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}