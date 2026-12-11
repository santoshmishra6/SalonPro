<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'The provided credentials do not match our records.',
                ]);
        }

        $request->session()->regenerate();

        /** @var User $user */
        $user = $request->user();

        // Check whether the account is active
        if (!$user->is_active) {

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Your account is inactive. Please contact support.',
                ]);
        }

        // Get the user's active salon role
        $role = DB::table('salon_user')
            ->join('roles', 'salon_user.role_id', '=', 'roles.id')
            ->where('salon_user.user_id', $user->id)
            ->where('salon_user.status', 'active')
            ->value('roles.slug');

        return redirect()->intended(
            $this->redirectPathFor($role)
        );
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectPathFor(?string $role): string
    {
        return match ($role) {
            'super-admin' => '/super-admin/dashboard',
            'owner' => '/owner/dashboard',
            'manager' => '/owner/dashboard',
            'receptionist' => '/receptionist/dashboard',
            'employee' => '/employee/dashboard',
            'customer' => '/customer/dashboard',
            default => '/',
        };
    }
}
