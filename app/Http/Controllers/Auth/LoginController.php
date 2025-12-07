<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $creds = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required','string'],
        ]);

        if (!Auth::attempt($creds, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Неверный логин или пароль.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = $request->user();

        // те же проверки, что в middleware — но при логине показываем сразу
        if ($user->trashed()) {
            Auth::logout();
            return redirect()->route('login.show')
                ->withErrors(['email' => 'Ваша учетная запись удалена, обратитесь в администрацию проекта rrr@hh.com']);
        }

        /*if ($user->status === 'deactivated') {
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Ваша учетная запись деактивирована, обратитесь в администрацию проекта rrr@hh.com']);
        }*/

        if (!$user->hasVerifiedEmail()) {
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Ваша учетная запись не активирована! Проверьте ваш email и пройдите по ссылке для активации вашей учетной записи.']);
        }

        // редирект: админ в админку, остальные — на главную
        //if ($user->hasRole('admin') ) {
            return redirect()->route('filament.admin.pages.workspace');
        //}
        return redirect()->intended('/');
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->to('/');
    }
}
