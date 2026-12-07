@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
<div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
    {{-- Left Column: Login Form --}}
    <div class="flex flex-col justify-between p-6 sm:p-8 lg:p-12 bg-[#f6f2ef]">
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="font-editorial text-3xl font-bold tracking-wide text-[#221f1e] no-underline">
                SALONPRO
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm text-[#6e6560] hover:text-[#221f1e] no-underline transition">
                <i class="bi bi-arrow-left"></i>
                <span>Storefront</span>
            </a>
        </div>

        <div class="flex items-center justify-center my-8">
            <div class="auth-form-card w-full max-w-md p-6 sm:p-8">
                <h1 class="text-2xl sm:text-3xl font-bold text-[#221f1e] mb-1">Welcome back</h1>
                <p class="text-sm text-[#6e6560] mb-6">
                    Sign in to manage your salon branches, appointments, billing, and team.
                </p>

                @if (session('status'))
                    <div class="alert alert-success py-2 px-3 small rounded-3 mb-4" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger py-2 px-3 small rounded-3 mb-4" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" id="loginForm" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#221f1e] mb-1.5">
                            Email Address
                        </label>
                        <input
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="name@salonpro.app"
                            required
                            autofocus
                            autocomplete="email"
                        >
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#221f1e]">
                                Password
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-medium text-[#9e2a24] hover:text-[#83211c] no-underline">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <div class="input-group">
                            <input
                                type="password"
                                class="form-control @error('password') is-invalid @enderror"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password"
                            >
                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                id="togglePasswordBtn"
                                aria-label="Toggle password visibility"
                                style="border-color: #e3dbd5; border-radius: 0 12px 12px 0;"
                            >
                                <i class="bi bi-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 text-xs text-[#6e6560] cursor-pointer select-none">
                            <input type="checkbox" name="remember" id="remember" class="rounded border-[#e3dbd5] text-[#9e2a24]" {{ old('remember') ? 'checked' : '' }}>
                            <span>Remember this device</span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="btn-crimson w-full" id="loginSubmitBtn">
                            Sign In
                        </button>
                    </div>
                </form>

                <div class="border-t border-[#e3dbd5] mt-6 pt-5 text-center text-xs text-[#6e6560]">
                    New salon business?
                    <a href="{{ route('register') }}" class="font-semibold text-[#9e2a24] hover:text-[#83211c] no-underline ml-1">
                        Register your salon
                    </a>
                </div>
            </div>
        </div>

        <div class="text-center text-xs text-[#6e6560]">
            &copy; {{ date('Y') }} SalonPro. Multi-tenant salon &amp; beauty parlour management.
        </div>
    </div>

    {{-- Right Column: Multi-Tenant & Branch Highlights --}}
    <div class="hidden lg:flex flex-col justify-between p-12 text-white auth-visual-panel">
        <div>
            <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-1.5 text-xs font-medium tracking-wide">
                <i class="bi bi-buildings"></i>
                Multi-Branch &amp; Multi-Tenant Workspace
            </span>
        </div>

        <div class="max-w-lg space-y-6">
            <h2 class="font-editorial text-5xl font-semibold leading-tight">
                Every branch, stylist, and booking in one calm command center.
            </h2>
            <p class="text-sm text-white/75 leading-relaxed">
                Log in with your SalonPro credentials to manage salon branches, appointments, billing, inventory, and reports across owners, branch managers, receptionists, stylists, and customers.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div class="rounded-2xl bg-white/10 border border-white/20 p-4 backdrop-blur-sm">
                    <div class="text-sm font-semibold mb-1 flex items-center gap-2">
                        <i class="bi bi-calendar2-check"></i>
                        <span>Live Slot Control</span>
                    </div>
                    <p class="text-xs text-white/75 mb-0 leading-relaxed">
                        Prevent overlapping appointments across online bookings and walk-ins.
                    </p>
                </div>

                <div class="rounded-2xl bg-white/10 border border-white/20 p-4 backdrop-blur-sm">
                    <div class="text-sm font-semibold mb-1 flex items-center gap-2">
                        <i class="bi bi-shield-lock"></i>
                        <span>Isolated Tenant Data</span>
                    </div>
                    <p class="text-xs text-white/75 mb-0 leading-relaxed">
                        Company-scoped records with role and branch access enforcement.
                    </p>
                </div>
            </div>
        </div>

        <div class="text-xs text-white/70">
            Single Laravel 12 backend ready for web and future Flutter Android access via Laravel Sanctum.
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#togglePasswordBtn').on('click', function () {
            const $input = $('#password');
            const $icon = $('#togglePasswordIcon');
            const isPassword = $input.attr('type') === 'password';

            $input.attr('type', isPassword ? 'text' : 'password');
            $icon.toggleClass('bi-eye', !isPassword).toggleClass('bi-eye-slash', isPassword);
        });

        $('#loginForm').on('submit', function () {
            $('#loginSubmitBtn').prop('disabled', true).text('Signing in...');
        });
    });
</script>
@endpush