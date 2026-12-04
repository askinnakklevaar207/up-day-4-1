<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt(['login' => $request->login, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['login' => 'Неверный логин или пароль.']);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string', 'min:6', 'regex:/^[A-Za-z0-9]+$/', 'unique:users,login'],
            'password' => ['required', 'string', 'min:8', Password::min(8)],
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255|unique:users,email',
        ], [
            'login.regex' => 'Логин должен содержать только латинские буквы и цифры.',
            'login.unique' => 'Такой логин уже занят.',
        ]);

        User::create([
            'login' => $request->login,
            'password' => Hash::make($request->password),
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'role' => 'user',
        ]);

        return redirect()->route('login')->with('success', 'Регистрация прошла успешно. Войдите в систему.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}