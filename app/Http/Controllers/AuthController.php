<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validate the input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        // Check email and password
        if (!Auth::attempt($credentials)) {
            // Handle failed login, only preseveres the email
            return back()->withErrors([
                'email' => 'Invalid email or password',
            ])->onlyInput('email');
        }

        // Check is the account suspended
        if (!Auth::user()->is_active) {
            Auth::logout();

            return back()->withErrors([
                'account' => 'Your account has been suspended',
            ])->onlyInput('account');
        }

        // Regenerate session after successful login
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidates the old session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
