<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = $request->user();

            // Redirect by role once your role helper/relation is wired on User
            $role = $user->role ?? $user->role_name ?? null;

            return match ($role) {
                'super-admin'    => redirect()->intended('/super-admin/dashboard'),
                'owner'          => redirect()->intended('/owner/dashboard'),
                'branch-manager' => redirect()->intended('/owner/dashboard'),
                'receptionist'   => redirect()->intended('/receptionist/dashboard'),
                'employee'       => redirect()->intended('/employee/dashboard'),
                'customer'       => redirect()->intended('/customer/dashboard'),
                default          => redirect()->intended('/'),
            };
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}