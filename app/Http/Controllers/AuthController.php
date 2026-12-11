<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Show the login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Log the user in
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Same message for wrong email and wrong password
        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Invalid email or password.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()
            ->route('students.index')
            ->with('success', 'Logged in successfully!');
    }

    // Show the register form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Save a new user and log them in
    public function register(Request $request)
    {
        // Role is not validated here, so every new user gets the default "user" role
        $user = User::create($request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]));

        Auth::login($user);

        return redirect()
            ->route('students.index')
            ->with('success', "Welcome {$user->name}, your account has been created!");
    }

    // Log the user out
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Logged out successfully!');
    }
}
