@extends('layouts.auth')

@section('title', 'Sign In — SalonPro')

@push('styles')
<style>
    /* ============================================================
       LOGIN PAGE — Editorial Split
    ============================================================ */
    :root {
        --lg-bg: #f6f2ef;
        --lg-surface: #ffffff;
        --lg-ink: #221f1e;
        --lg-ink-muted: #6e6560;
        --lg-border: #e3dbd5;
        --lg-crimson: #9e2a24;
        --lg-crimson-hover: #83211c;
        --lg-gold: #c9a86a;
        --lg-gold-bright: #e0c28a;
        --lg-gold-dim: rgba(201, 168, 106, 0.35);

        --lg-ease-out: cubic-bezier(0.16, 1, 0.3, 1);
    }

    /* ============================================================
       LEFT PANEL BACKGROUND
    ============================================================ */
    .lg-left {
        background: var(--lg-bg);
        position: relative;
        overflow: hidden;
    }
    .lg-left::before {
        content: '';
        position: absolute;
        inset: 0;
        pointer-events: none;
        opacity: 0.35;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='2'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.08'/%3E%3C/svg%3E");
    }

    /* ============================================================
       WORDMARK + BACK LINK
    ============================================================ */
    .lg-wordmark {
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: var(--lg-ink);
        text-decoration: none;
        position: relative;
        display: inline-block;
        transition: color 0.3s ease;
    }
    .lg-wordmark::after {
        content: '';
        position: absolute;
        left: 0; right: 0; bottom: -4px;
        height: 1px;
        background: var(--lg-gold);
        transform: scaleX(0);
        transform-origin: right;
        transition: transform 0.5s var(--lg-ease-out);
    }
    .lg-wordmark:hover { color: var(--lg-ink); }
    .lg-wordmark:hover::after {
        transform: scaleX(1);
        transform-origin: left;
    }

    .lg-back {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.78rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        font-weight: 500;
        color: var(--lg-ink-muted);
        text-decoration: none;
        transition: color 0.2s ease, gap 0.3s ease;
    }
    .lg-back:hover { color: var(--lg-ink); gap: 0.7rem; }

    /* ============================================================
       CARD
    ============================================================ */
    .lg-card {
        background: var(--lg-surface);
        border: 1px solid var(--lg-border);
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow:
            0 1px 2px rgba(34, 31, 30, 0.04),
            0 12px 32px rgba(34, 31, 30, 0.06);
        position: relative;
        animation: lgCardIn 0.9s var(--lg-ease-out) both;
    }
    @keyframes lgCardIn {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @media (max-width: 576px) {
        .lg-card { padding: 1.75rem; border-radius: 16px; }
    }

    .lg-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.62rem;
        letter-spacing: 0.3em;
        text-transform: uppercase;
        color: var(--lg-crimson);
        font-weight: 600;
        margin-bottom: 0.9rem;
    }
    .lg-eyebrow::before { content: ''; width: 20px; height: 1px; background: currentColor; }

    .lg-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(1.9rem, 3vw, 2.4rem);
        font-weight: 600;
        line-height: 1.1;
        letter-spacing: -0.01em;
        color: var(--lg-ink);
        margin-bottom: 0.6rem;
    }
    .lg-title em { font-style: italic; color: var(--lg-crimson); }

    .lg-sub {
        font-size: 0.88rem;
        color: var(--lg-ink-muted);
        line-height: 1.65;
        margin-bottom: 1.9rem;
    }

    /* ============================================================
       FORM FIELDS
    ============================================================ */
    .lg-field { position: relative; margin-bottom: 1.35rem; }
    .lg-label {
        display: block;
        font-size: 0.66rem;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        font-weight: 600;
        color: var(--lg-ink);
        margin-bottom: 0.5rem;
    }
    .lg-input {
        width: 100%;
        background: transparent;
        border: none;
        border-bottom: 1px solid var(--lg-border);
        border-radius: 0;
        padding: 0.6rem 0;
        font-size: 0.95rem;
        color: var(--lg-ink);
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }
    .lg-input:focus {
        outline: none;
        border-bottom-color: var(--lg-crimson);
        box-shadow: 0 1px 0 0 var(--lg-crimson);
    }
    .lg-input.is-invalid { border-bottom-color: #dc3545; box-shadow: 0 1px 0 0 #dc3545; }
    .lg-input::placeholder { color: #b5aca6; }

    .lg-error-text {
        display: block;
        margin-top: 0.4rem;
        font-size: 0.72rem;
        color: #dc3545;
        letter-spacing: 0.02em;
    }

    /* Password wrapper + eye toggle */
    .lg-pw-wrap { position: relative; }
    .lg-pw-wrap .lg-input { padding-right: 2.5rem; }
    .lg-pw-toggle {
        position: absolute;
        right: 0;
        bottom: 0.4rem;
        width: 32px;
        height: 32px;
        background: transparent;
        border: none;
        color: var(--lg-ink-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .lg-pw-toggle:hover {
        color: var(--lg-crimson);
        background: rgba(158, 42, 36, 0.06);
    }

    .lg-forgot {
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--lg-crimson);
        text-decoration: none;
        letter-spacing: 0.02em;
        transition: color 0.2s ease;
    }
    .lg-forgot:hover { color: var(--lg-crimson-hover); text-decoration: underline; }

    /* Remember checkbox */
    .lg-check {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.82rem;
        color: var(--lg-ink-muted);
        cursor: pointer;
        user-select: none;
    }
    .lg-check input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: var(--lg-crimson);
        cursor: pointer;
    }

    /* ============================================================
       SUBMIT
    ============================================================ */
    .lg-submit {
        width: 100%;
        background: var(--lg-crimson);
        color: #fff;
        border: none;
        padding: 1rem 1.5rem;
        font-size: 0.72rem;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        font-weight: 700;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition: all 0.3s var(--lg-ease-out);
        box-shadow: 0 8px 20px rgba(158, 42, 36, 0.25);
    }
    .lg-submit::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, transparent 30%, rgba(255,255,255,0.25) 50%, transparent 70%);
        transform: translateX(-100%);
        transition: transform 0.8s ease;
    }
    .lg-submit:hover {
        background: var(--lg-crimson-hover);
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(158, 42, 36, 0.35);
    }
    .lg-submit:hover::before { transform: translateX(100%); }
    .lg-submit:disabled { opacity: 0.7; transform: none; cursor: wait; }

    /* ============================================================
       ALERTS
    ============================================================ */
    .lg-alert {
        border-radius: 12px;
        padding: 0.75rem 1rem;
        font-size: 0.8rem;
        margin-bottom: 1.35rem;
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        line-height: 1.5;
    }
    .lg-alert i { flex-shrink: 0; margin-top: 0.1rem; }
    .lg-alert-danger {
        background: #fef5f4;
        border: 1px solid #f5c8c4;
        color: var(--lg-crimson);
    }
    .lg-alert-success {
        background: #f2faf5;
        border: 1px solid #b8e2c8;
        color: #1e7e4f;
    }

    /* ============================================================
       RIGHT PANEL
    ============================================================ */
    .lg-right {
        background:
            radial-gradient(circle at 25% 15%, rgba(139,102,83,1) 0%, transparent 45%),
            radial-gradient(circle at 85% 90%, rgba(125,89,72,1) 0%, transparent 40%),
            linear-gradient(160deg, #6e5041 0%, #4f372b 100%);
        position: relative;
        overflow: hidden;
    }
    .lg-right::before {
        content: '';
        position: absolute;
        inset: 0;
        pointer-events: none;
        opacity: 0.4;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='2'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.12'/%3E%3C/svg%3E");
    }
    .lg-right::after {
        content: '';
        position: absolute;
        width: 480px; height: 480px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(201,168,106,0.22), transparent 65%);
        bottom: -180px; right: -140px;
        animation: lgBlob 14s ease-in-out infinite;
        pointer-events: none;
    }
    @keyframes lgBlob {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(-30px, -40px) scale(1.08); }
    }
    .lg-right > * { position: relative; z-index: 2; }

    .lg-right-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255,255,255,0.12);
        border: 1px solid rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
        padding: 0.5rem 1rem;
        border-radius: 999px;
        font-size: 0.68rem;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #fff;
        font-weight: 500;
    }

    .lg-right-headline {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(2rem, 3.4vw, 2.9rem);
        font-weight: 600;
        line-height: 1.1;
        letter-spacing: -0.01em;
        color: #fff;
    }
    .lg-right-headline em {
        font-style: italic;
        color: var(--lg-gold);
    }

    /* Stat row on right */
    .lg-stats {
        display: flex;
        gap: 2rem;
        padding: 1.25rem 0;
        border-top: 1px solid rgba(255,255,255,0.14);
        border-bottom: 1px solid rgba(255,255,255,0.14);
        margin: 1.75rem 0;
    }
    .lg-stat-value {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.7rem;
        font-weight: 600;
        color: #fff;
        line-height: 1;
    }
    .lg-stat-label {
        font-size: 0.6rem;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.55);
        margin-top: 0.4rem;
    }

    /* Feature cards */
    .lg-feature {
        background: rgba(255,255,255,0.07);
        border: 1px solid rgba(255,255,255,0.14);
        border-radius: 16px;
        padding: 1.1rem 1.2rem;
        backdrop-filter: blur(10px);
        transition: all 0.4s var(--lg-ease-out);
    }
    .lg-feature:hover {
        background: rgba(255,255,255,0.11);
        border-color: rgba(201,168,106,0.4);
        transform: translateY(-2px);
    }
    .lg-feature-icon {
        width: 32px; height: 32px;
        border-radius: 10px;
        background: rgba(201,168,106,0.18);
        border: 1px solid rgba(201,168,106,0.35);
        color: var(--lg-gold);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        margin-bottom: 0.6rem;
    }
    .lg-feature-title {
        font-size: 0.82rem;
        font-weight: 600;
        color: #fff;
        margin-bottom: 0.3rem;
        letter-spacing: 0.01em;
    }
    .lg-feature-text {
        font-size: 0.74rem;
        color: rgba(255,255,255,0.7);
        line-height: 1.55;
        margin: 0;
    }

    .lg-right-footer {
        font-size: 0.7rem;
        color: rgba(255,255,255,0.5);
        letter-spacing: 0.04em;
        line-height: 1.6;
    }
    .lg-right-footer strong { color: var(--lg-gold); font-weight: 600; }

    /* ============================================================
       LEFT FOOTER + REGISTER CTA
    ============================================================ */
    .lg-left-footer {
        font-size: 0.72rem;
        color: var(--lg-ink-muted);
        text-align: center;
        letter-spacing: 0.02em;
    }

    .lg-register-cta {
        border-top: 1px solid var(--lg-border);
        margin-top: 1.75rem;
        padding-top: 1.35rem;
        text-align: center;
        font-size: 0.78rem;
        color: var(--lg-ink-muted);
        line-height: 1.6;
    }
    .lg-register-cta a {
        font-weight: 600;
        color: var(--lg-crimson);
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .lg-register-cta a:hover {
        color: var(--lg-crimson-hover);
        text-decoration: underline;
    }
    .lg-register-cta .divider {
        display: inline-block;
        margin: 0 0.5rem;
        color: var(--lg-border);
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.01ms !important;
            transition-duration: 0.01ms !important;
        }
        .lg-card { animation: none; }
    }
</style>
@endpush

@section('content')
<div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">

    {{-- ==========================================================
         LEFT PANEL — FORM
    ========================================================== --}}
    <div class="lg-left flex flex-col justify-between p-6 sm:p-8 lg:p-12">

        {{-- Top bar --}}
        <div class="flex items-center justify-between relative z-10">
            <a href="{{ route('home') }}" class="lg-wordmark text-3xl no-underline">
                SALONPRO
            </a>
            <a href="{{ route('home') }}" class="lg-back">
                <i class="bi bi-arrow-left"></i>
                <span>Storefront</span>
            </a>
        </div>

        {{-- Card --}}
        <div class="flex items-center justify-center my-8 relative z-10">
            <div class="lg-card w-full max-w-md">

                <div class="lg-eyebrow">Welcome back</div>
                <h1 class="lg-title">
                    Sign in to your <em>salon</em>.
                </h1>
                <p class="lg-sub">
                    Manage branches, appointments, billing, and your team — all in one place.
                </p>

                @if (session('status'))
                    <div class="lg-alert lg-alert-success" role="alert" aria-live="polite">
                        <i class="bi bi-check-circle-fill"></i>
                        <div>{{ session('status') }}</div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="lg-alert lg-alert-danger" role="alert" aria-live="assertive">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" id="loginForm" novalidate>
                    @csrf

                    {{-- Email --}}
                    <div class="lg-field">
                        <label for="email" class="lg-label">Email Address</label>
                        <input
                            type="email"
                            class="lg-input @error('email') is-invalid @enderror"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="name@salonpro.app"
                            required
                            autofocus
                            autocomplete="email"
                            aria-describedby="@error('email') email-error @enderror"
                        >
                        @error('email')
                            <span class="lg-error-text" id="email-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="lg-field">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label for="password" class="lg-label mb-0">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="lg-forgot">
                                    Forgot?
                                </a>
                            @endif
                        </div>
                        <div class="lg-pw-wrap">
                            <input
                                type="password"
                                class="lg-input @error('password') is-invalid @enderror"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password"
                                aria-describedby="@error('password') password-error @enderror"
                            >
                            <button
                                type="button"
                                class="lg-pw-toggle"
                                id="togglePasswordBtn"
                                aria-label="Show password"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="lg-error-text" id="password-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Remember --}}
                    <div class="d-flex align-items-center justify-content-between mt-3 mb-4">
                        <label class="lg-check">
                            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <span>Remember this device</span>
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="lg-submit" id="loginSubmitBtn">
                        <span class="btn-label">Sign In</span>
                        <i class="bi bi-arrow-right btn-arrow"></i>
                    </button>
                </form>

                <div class="lg-register-cta">
                    New salon business?
                    <a href="{{ route('register') }}">Register your salon</a>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="lg-left-footer relative z-10">
            &copy; {{ date('Y') }} SalonPro. Multi-tenant salon &amp; beauty parlour management.
        </div>
    </div>

    {{-- ==========================================================
         RIGHT PANEL — VISUAL
    ========================================================== --}}
    <div class="lg-right hidden lg:flex flex-col justify-between p-12 text-white">

        <div>
            <span class="lg-right-badge">
                <i class="bi bi-buildings"></i>
                Multi-Branch &amp; Multi-Tenant Workspace
            </span>
        </div>

        <div class="max-w-lg">
            <h2 class="lg-right-headline mb-4">
                Every branch, stylist, and booking in one calm <em>command center</em>.
            </h2>
            <p class="text-sm text-white/70 leading-relaxed mb-0">
                Sign in with your SalonPro credentials to manage salon branches, appointments, billing, inventory, and reports — across owners, branch managers, receptionists, and stylists.
            </p>

            {{-- Hero stats --}}
            <div class="lg-stats">
                <div>
                    <div class="lg-stat-value">2,400+</div>
                    <div class="lg-stat-label">Salons</div>
                </div>
                <div>
                    <div class="lg-stat-value">98%</div>
                    <div class="lg-stat-label">Uptime</div>
                </div>
                <div>
                    <div class="lg-stat-value">12k</div>
                    <div class="lg-stat-label">Bookings / month</div>
                </div>
            </div>

            {{-- Feature cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="lg-feature">
                    <div class="lg-feature-icon"><i class="bi bi-calendar2-check"></i></div>
                    <div class="lg-feature-title">Live Slot Control</div>
                    <p class="lg-feature-text">Prevent overlapping appointments across online bookings and walk-ins.</p>
                </div>

                <div class="lg-feature">
                    <div class="lg-feature-icon"><i class="bi bi-shield-lock"></i></div>
                    <div class="lg-feature-title">Isolated Tenant Data</div>
                    <p class="lg-feature-text">Company-scoped records with role and branch access enforcement.</p>
                </div>
            </div>
        </div>

        <div class="lg-right-footer">
            Built on <strong>Laravel 12</strong> · Ready for Flutter Android access via Laravel Sanctum.
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        /* ---------- Password toggle — icon + state ---------- */
        $('#togglePasswordBtn').on('click', function () {
            const $input = $('#password');
            const $icon  = $(this).find('i');
            const isPassword = $input.attr('type') === 'password';

            $input.attr('type', isPassword ? 'text' : 'password');
            $icon.toggleClass('bi-eye', !isPassword)
                 .toggleClass('bi-eye-slash', isPassword);
            $(this).attr('aria-label', isPassword ? 'Hide password' : 'Show password');
        });

        /* ---------- Submit state ---------- */
        $('#loginForm').on('submit', function () {
            const $btn = $('#loginSubmitBtn');
            $btn.prop('disabled', true)
                .find('.btn-label').text('Signing in...')
                .end().find('.btn-arrow')
                .removeClass('bi-arrow-right')
                .addClass('bi-check-circle-fill');
        });
    });
</script>
@endpush