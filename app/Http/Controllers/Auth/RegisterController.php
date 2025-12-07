<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    public function show()
    {
        $countries = config('countries.eurasia');
        return view('auth.register', compact('countries'));
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'email' => ['required','email','unique:users,email'],
            'password' => ['required','confirmed','min:8'],
            'org_type' => ['required', Rule::in(['shipper','carrier'])],
            'country'  => ['required','string'],
        ]);

        $user = User::create([
            'name' => $data['email'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'org_type' => $data['org_type'],
            'country'  => $data['country'],
            'status'   => 'active',
        ]);

        $user->assignRole('user'); // роль по типу

        event(new Registered($user));

        return redirect()->route('verification.notice')
            ->with('success','На ваш e-mail отправлена ссылка для активации.');
    }
}
