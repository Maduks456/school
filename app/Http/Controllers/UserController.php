<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function LoginPage()
    {
        return view('auth.login');
    }

    public function RegisterPage()
    {
        return view('auth.register');
    }
    public function Regstore(Request $request) {
        $validated= $request->validate([
            "role" => 'required',
            "name" => 'required| max:255',
            "surname" => 'required| max:255',
            "email" => ['required', 'email', Rule::unique('users', 'email')],
            "password" => ["required", Password::min(6)->numbers()->letters()->symbols(), "confirmed"]
        ]);
        User::create($validated);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => ['required'],
        ]);
        if (! Auth::attempt($validated)) {
            throw ValidationException::withMessages([
                'email' => 'Wrong password or email',
            ]);
        }
        $request->session()->regenerate();

        return redirect('/');
    }

    public function destroy()
    {
        Auth::logout();

        return redirect('/');
    }
}
