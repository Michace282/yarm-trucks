<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckUserStatus
{
    public function handle(Request $request, Closure $next)
    {
        $u = $request->user();

        if ($u->trashed()) {
            auth()->logout();
            return redirect()->route('login.show')
                ->withErrors(['email'=>'Ваша учётная запись удалена, обратитесь в администрацию проекта rrr@hh.com']);
        }

        if ($u->status === 'deactivated') {
            auth()->logout();
            return redirect()->route('login.show')
                ->withErrors(['email'=>'Ваша учётная запись деактивирована, обратитесь в администрацию проекта rrr@hh.com']);
        }

        if (!$u->hasVerifiedEmail()) {
            auth()->logout();
            return redirect()->route('login.show')
                ->withErrors(['email'=>'Ваша учётная запись не активирована! Проверьте ваш e-mail и пройдите по ссылке для активации.']);
        }

        return $next($request);
    }
}
