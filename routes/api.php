<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

// Пример API-маршрута
Route::get('/ping', function () {
    return response()->json(['status' => 'ok']);
});

Route::middleware(['auth:sanctum'])->group(function () {

    // Получить сообщения чата (user ↔ user)
    Route::get('/chat/{user}', [ChatController::class, 'messages'])
        ->name('chat.messages');

    // Отправить сообщение
    Route::post('/chat/{user}/send', [ChatController::class, 'send'])
        ->name('chat.send');

    // Пометить входящие как прочитанные
    Route::post('/chat/{user}/read', [ChatController::class, 'markRead'])
        ->name('chat.read');

});