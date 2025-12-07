<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class VerificationController extends Controller
{
    /**
     * Страница "Подтвердите ваш email"
     */
    public function notice()
    {
        return view('auth.verify-email');
    }

    /**
     * Подтверждение email (по ссылке)
     */
    public function verify(EmailVerificationRequest $request)
    {
        // помечаем email как подтверждённый
        $request->fulfill();

        return redirect('/')->with('success', 'Email успешно подтверждён!');
    }

    /**
     * Повторная отправка письма
     */
    public function send(Request $request)
    {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('message', 'Письмо отправлено!');
    }
}
