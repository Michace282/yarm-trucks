<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerifyNewEmail;
use Filament\Forms\Form;

use Filament\Pages\Concerns\HasActions;

class ProfilePage extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static ?string $navigationLabel = 'Персональные данные';
    protected static ?string $title = 'Персональные данные';
    protected static ?string $slug = 'profile';
    protected static string $view = 'filament.pages.profile-page';
    protected static ?int $navigationSort = 999;

    public array $documents = [];



    public ?array $data = [];

    public function mount(): void
    {
        $user = Auth::user();

        $this->data = $user->only([
            'name',
            'organization_name',
            'phone_main',
            'phone_extra_1',
            'phone_extra_2',
            'country',
            'city',
            'legal_address',
            'email',
            'org_type',
        ]);

    // ВАЖНО: Заполняем форму

    // Загружаем документы
        $this->documents = $user->documents()->get()->toArray();
    }

    public function form(Form $form): Form
    {
        return $form
        ->schema($this->getFormSchema())
        ->statePath('data');
    }

    public function afterMount(): void
    {
        $this->form->fill($this->data);
    }

    public function changePasswordConfirm()
    {
        $this->dispatch('open-modal', id: 'confirm-change-password');
    }

    public function deleteDocument($id)
    {
        $doc = \App\Models\UserDocument::find($id);

        if (!$doc || $doc->user_id !== Auth::id()) {
            return;
        }

        \Storage::disk('public')->delete($doc->file_path);
        $doc->delete();

        Notification::make()
        ->title('Документ удалён')
        ->success()
        ->send();

        $this->dispatch('reload-page');
    }

    protected function getFormSchema(): array
    {
        $user = Auth::user();

        return [
            Forms\Components\Section::make('Контактная информация')
            ->schema([
                Forms\Components\TextInput::make('organization_name')
                ->label('Название организации')
                ->required(),

                Forms\Components\TextInput::make('name')
                ->label('Имя контактного лица')
                ->required(),    

                Forms\Components\TextInput::make('phone_main')
                ->label('Телефон основной')
                ->required()
                ->tel()
                ->disabled(fn() => $user->isDeactivated()),

                Forms\Components\TextInput::make('phone_extra_1')
                ->label('Доп. телефон 1')
                ->tel()
                ->disabled(fn() => $user->isDeactivated()),

                Forms\Components\TextInput::make('phone_extra_2')
                ->label('Доп. телефон 2')
                ->tel()
                ->disabled(fn() => $user->isDeactivated()),

                Forms\Components\Select::make('country')
                ->label('Страна')
                ->options(array_combine(config('countries.eurasia'), config('countries.eurasia')))
                ->required()
                ->searchable()
                ->disabled(fn() => $user->isDeactivated()),

                Forms\Components\TextInput::make('city')
                ->label('Город')
                ->required()
                ->disabled(fn() => $user->isDeactivated()),

                Forms\Components\Textarea::make('legal_address')
                ->label('Юридический адрес')
                ->rows(3)
                ->disabled(fn() => $user->isDeactivated()),

                Forms\Components\TextInput::make('email')
                ->label('Email')
                ->email()
                ->required()
                ->disabled(fn() => $user->isDeactivated()),

             Forms\Components\FileUpload::make('avatar')
    ->label('Аватар')
    ->image()
    ->maxSize(2048) // 2 MB
    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif'])
    ->helperText('Вы можете загрузить изображение в формате JPG, GIF, PNG. Максимальный размер — 150×150 px.')
    ->storeFiles(false)
    ->dehydrated(false)
    ->reactive()
    ->afterStateUpdated(function ($state, callable $set) {

        if (!$state) return;

        /** @var \Livewire\Features\SupportFileUploads\TemporaryUploadedFile $file */
        $file = $state;

        // Проверяем размеры изображения
        [$width, $height] = getimagesize($file->getRealPath());

        if ($width > 150 || $height > 150) {

            // Показываем ошибку пользователю
            \Filament\Notifications\Notification::make()
                ->title('Размер изображения слишком большой')
                ->body("Аватар должен быть не больше 150×150 px. Вы загрузили {$width}×{$height}px.")
                ->danger()
                ->send();

            // Сбрасываем поле аватара
            $set('avatar', null);

            return;
        }

        $user = Auth::user();

        $tmpPath = $file->getRealPath();
        $filename = time() . '_' . $file->getClientOriginalName();
        $directory = storage_path('app/public/avatars');

        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        $destination = $directory . '/' . $filename;

        copy($tmpPath, $destination);

        $relativePath = 'avatars/' . $filename;

        // сохраняем в состояние формы
        $this->data['avatar'] = $relativePath;

        // сохраняем в модель пользователя
        $user->avatar = $relativePath;
        $user->save();
    }),
    Forms\Components\FileUpload::make('documents')
    ->label('Документы')
    ->multiple()
    ->maxSize(10240)
    ->storeFiles(false)
    ->afterStateUpdated(function ($state) {

        if (!$state) {
            return;
        }

        // state может быть строкой → делаем массив
        $files = is_array($state) ? $state : [$state];

        $user = Auth::user();

        foreach ($files as $file) {

            /** @var \Livewire\Features\SupportFileUploads\TemporaryUploadedFile $file */

            $tmpPath   = $file->getRealPath();
            $filename  = time().'_'.$file->getClientOriginalName();
            $directory = storage_path('app/public/user-documents');

// создаём папку при необходимости
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $filename = time() . '_' . $file->getClientOriginalName();

            $destination = $directory . '/' . $filename;

// сохраняем файл вручную в storage
            copy($tmpPath, $destination);

// сохраняем в БД путь ДЛЯ ОС
            $dbPath = 'user-documents/' . $filename;

            \App\Models\UserDocument::create([
                'user_id'       => $user->id,
                'type'          => $user->org_type,
    'file_path'     => $dbPath, // для URL asset('storage/'.$dbPath)
    'original_name' => $file->getClientOriginalName(),
]);


        }
    })
    ,
])
->columns(2),

];
}


public function sendPasswordReset()
{
    $email = Auth::user()->email;

    Password::sendResetLink(['email' => $email]);

    Notification::make()
    ->title('Письмо отправлено')
    ->body('На вашу почту отправлена ссылка для смены пароля.')
    ->success()
    ->send();
}

public function save(): void
{
    $user = Auth::user();
    $oldEmail = $user->email;
    $newEmail = $this->data['email'];

    if ($user->isDeactivated()) {
        Notification::make()
        ->title('Профиль деактивирован')
        ->danger()
        ->body('Редактирование недоступно. Обратитесь в администрацию.')
        ->send();
        return;
    }

        // Если email изменён – отключаем и отправляем письмо подтверждения
    if ($oldEmail !== $newEmail) {
        $user->email = $newEmail;
        $user->email_verified_at = null;
            $user->is_active = false; // если используется
            $user->save();

            // Генерируем временную URL
            $verifyUrl = URL::temporarySignedRoute(
                'verify.new.email',
                now()->addMinutes(60),
                ['id' => $user->id, 'email' => $newEmail]
            );

            Mail::to($newEmail)->send(new VerifyNewEmail($verifyUrl));

            Notification::make()
            ->title('Подтвердите новый email')
            ->body('На новый адрес отправлена ссылка. Профиль будет активирован после подтверждения.')
            ->warning()
            ->send();

            return;
        }

        // обычное обновление
        $user->update($this->data);

        Notification::make()
        ->title('Профиль сохранён')
        ->success()
        ->send();

        $this->dispatch('reload-page');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->check() && auth()->user()->hasRole('user');
    }
}
