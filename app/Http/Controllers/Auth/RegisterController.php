<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Salon;
use App\Models\User;
use App\Models\Role;
use App\Models\Branch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('auth.register-salon');
    }

    public function register(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            // Owner details
            'owner_name'  => 'required|string|max:120',
            'owner_phone' => 'required|string|max:20',
            'email'       => 'required|email|max:150|unique:users,email',
            'password'    => 'required|string|min:8|confirmed',

            // Salon details
            'business_name' => 'required|string|max:150',
            'address'       => 'required|string|max:255',
            'city'          => 'required|string|max:100',
            'timezone'      => 'required|string|max:60',

            // Terms
            'terms' => 'required|accepted',
        ]);

        try {
            [$user, $salon] = DB::transaction(function () use ($data) {

                // 1. Get the predefined Owner role
                $ownerRole = Role::where('slug', 'owner')->firstOrFail();

                // 2. Create owner account
                $user = User::create([
                    'name'      => $data['owner_name'],
                    'email'     => $data['email'],
                    'password'  => Hash::make($data['password']),
                    'phone'     => $data['owner_phone'],
                    'is_active' => true,
                ]);

                // 3. Generate unique salon slug
                $slug = $this->generateUniqueSlug(
                    $data['business_name']
                );

                // 4. Create salon
                $salon = Salon::create([
                    'owner_id' => $user->id,
                    'name'     => $data['business_name'],
                    'slug'     => $slug,
                    'phone'    => $data['owner_phone'],
                    'email'    => $data['email'],
                    'address'  => $data['address'],
                    'city'     => $data['city'],
                    'timezone' => $data['timezone'],
                ]);

                // 5. Create owner membership
                DB::table('salon_user')->insert([
                    'salon_id'  => $salon->id,
                    'user_id'   => $user->id,
                    'role_id'   => $ownerRole->id,
                    'status'    => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // 6. Create the first/main branch
                Branch::create([
                    'salon_id'    => $salon->id,
                    'branch_name' => $data['business_name'],
                    'branch_code' => 'MAIN',
                    'phone'       => $data['owner_phone'],
                    'address'     => $data['address'],
                    'city'        => $data['city'],
                    'timezone'    => $data['timezone'],
                    'is_main'     => true,
                    'status'      => 'active',
                ]);

                return [$user, $salon];
            });

            // 7. Automatically log in the owner
            Auth::login($user);
            $request->session()->regenerate();

            // 8. Send welcome email (currently a placeholder)
            $this->sendWelcomeEmail($user, $salon);

            // 9. Return response
            if ($request->expectsJson()) {
                return response()->json([
                    'success'  => true,
                    'message'  => "Welcome, {$user->name}! Your salon is ready.",
                    'redirect' => route('owner.dashboard'),
                ]);
            }

            return redirect()
                ->route('owner.dashboard')
                ->with(
                    'success',
                    "Welcome, {$user->name}! Your salon is ready."
                );

        } catch (\Throwable $e) {
echo $e->getMessage();exit;
            // Log the actual error for developers
            Log::error('Salon registration failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Show a safe message to the user
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registration failed. Please try again.',
                ], 500);
            }

            return back()
                ->withInput(
                    $request->except('password', 'password_confirmation')
                )
                ->withErrors([
                    'general' => 'Registration failed. Please try again.',
                ]);
        }
    }

    /**
     * Generate a unique slug from the salon name.
     */
    private function generateUniqueSlug(string $businessName): string
    {
        $base = Str::slug($businessName);

        if ($base === '') {
            $base = 'salon';
        }

        $slug = $base;
        $counter = 1;

        while (Salon::where('slug', $slug)->exists()) {
            $counter++;
            $slug = $base . '-' . $counter;
        }

        return $slug;
    }

    /**
     * Welcome email placeholder.
     */
    private function sendWelcomeEmail(User $user, Salon $salon): void
    {
        // Implement email sending when the mail class is ready.
    }
}
