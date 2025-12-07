<?php

use Illuminate\Support\Facades\Route;

// Пример API-маршрута
Route::get('/ping', function () {
    return response()->json(['status' => 'ok']);
});