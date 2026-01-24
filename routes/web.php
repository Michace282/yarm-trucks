<?php

use App\Http\Controllers\RoutingController;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Middleware\DisableFrontendCsrf;
use App\Models\User;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ChatUploadController;
use App\Http\Controllers\CarrierTruckController;


    Route::get('/ajax/carrier/trucks', [CarrierTruckController::class, 'index'])
    ->name('ajax.carrier.trucks');

     Route::get('/ajax/carrier/truck/{id}', [CarrierTruckController::class, 'truck'])
    ->name('ajax.carrier.truck');

    Route::get('/ajax/carrier/newChatItems', [CarrierTruckController::class, 'newChatItems'])
    ->name('ajax.carrier.newChatItems');

   
   Route::post('/chat/upload', [ChatUploadController::class, 'upload']);

    // Получить сообщения чата (user ↔ user)
    Route::get('/chat/{user}/{truck}/{cargo}/messages', [ChatController::class, 'messages'])
        ->name('chat.messages');

    Route::get('/chat/{user}/{truck}/{cargo}/mark-last-unread', [ChatController::class, 'markLastIncomingAsUnread']);
    

        // Получить сообщения чата (user ↔ user)
    Route::get('/chat/{user}/{truck}/{cargo}/info', [ChatController::class, 'info'])
        ->name('chat.info');

    // Отправить сообщение
    Route::post('/chat/{user}/{truck}/{cargo}/send', [ChatController::class, 'send'])
        ->name('chat.send');

    // Пометить входящие как прочитанные
    Route::post('/chat/{user}/{truck}/{cargo}/read', [ChatController::class, 'markRead'])
        ->name('chat.read');


Auth::routes(['verify' => true]);


Route::get('/', fn() => view('welcome'))->name('home');

// гостевые
Route::middleware(['guest', 'disable-csrf'])->group(function () {
    Route::get('/register', [RegisterController::class, 'show'])->name('register.show');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

// logout
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// e-mail verification
Route::get('/email/verify', fn() => view('auth.verify-email'))->middleware('auth')->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', function ($id, $hash, Request $request) {
    $user = User::findOrFail($id);

    // Проверка хеша
    if (! hash_equals(sha1($user->getEmailForVerification()), (string) $hash)) {
        abort(403, 'Неверная ссылка верификации.');
    }

    // Если не подтвержден — подтверждаем
    if (! $user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
    }

    // ❌ УБИРАЕМ авто-логин
    // Auth::login($user);

    // ➜ Перенаправляем на страницу логина с флеш-сообщением
    return redirect()
        ->route('login')
        ->with('success', 'Ваша почта подтверждена.');
})->name('verification.verify');
Route::post('/email/verification-notification', function (Request $request) {
    if ($request->user()->hasVerifiedEmail()) {
        return back()->with('info', 'Ваш e-mail уже подтверждён.');
    }
    $request->user()->sendEmailVerificationNotification();
    return back()->with('success', 'Ссылка для активации отправлена.');
})->middleware(['auth','throttle:6,1'])->name('verification.send');
Route::get('/', [RoutingController::class, 'root'])->name('root');
Route::get('{first}/{second}/{third}', [RoutingController::class, 'thirdLevel'])->name('third');
Route::get('{first}/{second}', [RoutingController::class, 'secondLevel'])->name('second');
Route::get('{any}', [RoutingController::class, 'firstLevel'])->name('any');

Route::get('/verify-new-email', function () {
    if (! request()->hasValidSignature()) {
        return 'Invalid or expired link';
    }

    $user = \App\Models\User::findOrFail(request('id'));

    if ($user->email !== request('email')) {
        return 'Email mismatch';
    }

    $user->email_verified_at = now();
    $user->is_active = true; // если используете
    $user->save();

    return redirect('/')
        ->with('success', 'Email успешно подтверждён!');
})->name('verify.new.email');

Route::post('/admin/verify-email/{user}', function (\App\Models\User $user) {
    $user->forceFill(['email_verified_at' => now()])->save();

    return back()->with('success', 'Email успешно активирован администратором.');
})->name('admin.verify.email.manual')->middleware(['auth']);
