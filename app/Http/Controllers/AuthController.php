<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register', ['units' => Unit::orderBy('name')->get()]);
    }

    public function register(RegisterRequest $request)
    {
        $user = User::create($request->validated()); // role әдепкі бойынша 'user'
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('tests.index')->with('success', 'Қош келдіңіз, '.$user->name.'!');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $default = $request->user()->can('admin') ? route('admin.dashboard') : route('tests.index');

            return redirect()->intended($default);
        }

        return back()->withErrors(['email' => 'Email немесе құпия сөз қате.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
