@extends('layouts.auth')

@section('title', 'List Your Salon — SalonPro')

@push('styles')
<style>
    :root {
        --reg-bg: #f6f2ef;
        --reg-surface: #ffffff;
        --reg-muted: #ece5e0;
        --reg-brown: #6e5041;
        --reg-brown-dark: #4f372b;
        --reg-crimson: #9e2a24;
        --reg-crimson-hover: #83211c;
        --reg-charcoal: #221f1e;
        --reg-ink-muted: #6e6560;
        --reg-border: #e3dbd5;
        --reg-gold: #c9a86a;
        --reg-gold-bright: #e0c28a;
        --reg-gold-dim: rgba(201, 168, 106, 0.35);
        --shadow-sm: 0 2px 8px rgba(34, 31, 30, 0.05);
        --shadow-md: 0 12px 28px rgba(34, 31, 30, 0.09);
        --reg-ease-out: cubic-bezier(0.16, 1, 0.3, 1);
    }

    .reg-page { background: var(--reg-bg); min-height: 100vh; }
    .reg-split {
        display: grid;
        grid-template-columns: 1fr;
        min-height: 100vh;
    }
    @media (min-width: 992px) {
        .reg-split { grid-template-columns: 460px 1fr; }
    }

    .reg-visual {
        background:
            radial-gradient(circle at 30% 20%, #8b6653 0%, transparent 45%),
            radial-gradient(circle at 80% 90%, #7d5948 0%, transparent 40%),
            linear-gradient(160deg, var(--reg-brown) 0%, var(--reg-brown-dark) 100%);
        color: #fff;
        padding: 2.5rem;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .reg-visual::before {
        content: '';
        position: absolute; inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");
        pointer-events: none;
    }
    .reg-visual::after {
        content: '';
        position: absolute;
        width: 340px; height: 340px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(201,168,106,0.24), transparent 70%);
        bottom: -120px; right: -100px;
        animation: regBlob 12s ease-in-out infinite;
        pointer-events: none;
    }
    @keyframes regBlob {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(-20px, -30px) scale(1.08); }
    }
    .reg-visual > * { position: relative; z-index: 2; }

    .reg-brand {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.7rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: #fff;
        text-decoration: none;
        display: inline-block;
        position: relative;
    }
    .reg-brand::after {
        content: '';
        position: absolute;
        left: 0; right: 0; bottom: -4px;
        height: 1px;
        background: var(--reg-gold);
        transform: scaleX(0);
        transform-origin: right;
        transition: transform 0.5s var(--reg-ease-out);
    }
    .reg-brand:hover { color: #fff; }
    .reg-brand:hover::after {
        transform: scaleX(1);
        transform-origin: left;
    }

    .reg-visual-headline {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(1.9rem, 3vw, 2.7rem);
        font-weight: 600;
        line-height: 1.12;
        letter-spacing: -0.01em;
        margin-bottom: 1rem;
    }
    .reg-visual-headline em { font-style: italic; color: var(--reg-gold); }

    .reg-feature-list {
        list-style: none; padding: 0; margin: 0;
        display: flex; flex-direction: column; gap: 1rem;
    }
    .reg-feature-list li {
        display: flex; gap: 0.8rem; align-items: flex-start;
        font-size: 0.85rem; color: rgba(255,255,255,0.82); line-height: 1.55;
    }
    .reg-feature-list i {
        width: 30px; height: 30px; border-radius: 9px;
        background: rgba(201,168,106,0.16);
        border: 1px solid rgba(201,168,106,0.35);
        color: var(--reg-gold);
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.85rem; flex-shrink: 0;
    }

    .reg-avatar-stack img {
        width: 30px; height: 30px; border-radius: 50%;
        border: 2px solid var(--reg-brown-dark);
        object-fit: cover; margin-left: -8px;
    }
    .reg-avatar-stack img:first-child { margin-left: 0; }

    .reg-form-panel {
        background: var(--reg-bg);
        padding: 2.5rem 1.5rem;
        display: flex; align-items: flex-start; justify-content: center;
        position: relative;
    }
    @media (min-width: 992px) {
        .reg-form-panel { padding: 3.5rem 3rem; align-items: center; }
    }

    .reg-form-wrap {
        width: 100%; max-width: 640px;
        animation: regCardIn 0.9s var(--reg-ease-out) both;
    }
    @keyframes regCardIn {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .reg-header { margin-bottom: 2.5rem; }
    .reg-eyebrow {
        display: inline-flex; align-items: center; gap: 0.5rem;
        font-size: 0.64rem; letter-spacing: 0.3em; text-transform: uppercase;
        color: var(--reg-crimson); font-weight: 600; margin-bottom: 0.85rem;
    }
    .reg-eyebrow::before { content: ''; width: 22px; height: 1px; background: currentColor; }

    .reg-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(2rem, 3.2vw, 2.7rem);
        font-weight: 600; line-height: 1.08; letter-spacing: -0.01em;
        color: var(--reg-charcoal); margin-bottom: 0.6rem;
    }
    .reg-title em { font-style: italic; color: var(--reg-crimson); }

    .reg-subtitle {
        font-size: 0.9rem; color: var(--reg-ink-muted);
        margin: 0; line-height: 1.65;
    }

    .reg-section { margin-bottom: 2rem; }
    .reg-section:last-of-type { margin-bottom: 0; }

    .reg-section-head {
        display: flex; align-items: center; gap: 0.7rem;
        font-size: 0.66rem; letter-spacing: 0.22em; text-transform: uppercase;
        font-weight: 700; color: var(--reg-charcoal);
        margin-bottom: 1.2rem; padding-bottom: 0.6rem;
        border-bottom: 1px solid var(--reg-border);
    }
    .reg-section-head .badge-num {
        width: 24px; height: 24px; border-radius: 50%;
        background: var(--reg-crimson); color: #fff;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.68rem; font-weight: 700; flex-shrink: 0;
    }

    .form-label {
        display: block; font-size: 0.64rem; letter-spacing: 0.22em;
        text-transform: uppercase; font-weight: 600;
        color: var(--reg-charcoal); margin-bottom: 0.5rem;
    }
    .form-label .req { color: var(--reg-crimson); margin-left: 0.15rem; }

    .reg-input {
        width: 100%; background: transparent; border: none;
        border-bottom: 1px solid var(--reg-border); border-radius: 0;
        padding: 0.55rem 0; font-size: 0.92rem; color: var(--reg-charcoal);
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }
    .reg-input:focus {
        outline: none;
        border-bottom-color: var(--reg-crimson);
        box-shadow: 0 1px 0 0 var(--reg-crimson);
    }
    .reg-input.is-invalid {
        border-bottom-color: #dc3545;
        box-shadow: 0 1px 0 0 #dc3545;
    }
    .reg-input::placeholder { color: #b5aca6; }

    .reg-error-text {
        display: block; margin-top: 0.4rem; font-size: 0.72rem;
        color: #dc3545; letter-spacing: 0.02em;
    }

    .reg-pw-wrap { position: relative; }
    .reg-pw-wrap .reg-input { padding-right: 2.5rem; }
    .reg-pw-toggle {
        position: absolute; right: 0; bottom: 0.35rem;
        width: 32px; height: 32px; background: transparent; border: none;
        color: var(--reg-ink-muted);
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 8px; font-size: 0.9rem; cursor: pointer;
        transition: all 0.2s ease;
    }
    .reg-pw-toggle:hover {
        color: var(--reg-crimson);
        background: rgba(158, 42, 36, 0.06);
    }

    .reg-pw-strength {
        display: flex; gap: 4px; margin-top: 0.5rem;
    }
    .reg-pw-bar {
        flex: 1; height: 3px; border-radius: 3px;
        background: var(--reg-border); transition: background 0.3s ease;
    }
    .reg-pw-strength[data-level="1"] .reg-pw-bar:nth-child(-n+1) { background: #dc3545; }
    .reg-pw-strength[data-level="2"] .reg-pw-bar:nth-child(-n+2) { background: #fd7e14; }
    .reg-pw-strength[data-level="3"] .reg-pw-bar:nth-child(-n+3) { background: #ffc107; }
    .reg-pw-strength[data-level="4"] .reg-pw-bar:nth-child(-n+4) { background: #198754; }

    .reg-pw-hint {
        font-size: 0.68rem; color: var(--reg-ink-muted);
        margin-top: 0.4rem; letter-spacing: 0.02em;
    }

    .reg-terms {
        display: flex; align-items: flex-start; gap: 0.65rem;
        font-size: 0.78rem; color: var(--reg-ink-muted); line-height: 1.55;
        margin-top: 1.75rem; padding-top: 1.25rem;
        border-top: 1px solid var(--reg-border);
    }
    .reg-terms input[type="checkbox"] {
        margin-top: 0.2rem; flex-shrink: 0; width: 16px; height: 16px;
        accent-color: var(--reg-crimson); cursor: pointer;
    }
    .reg-terms label { cursor: pointer; }
    .reg-terms a {
        color: var(--reg-crimson); text-decoration: none;
        font-weight: 600; transition: color 0.2s ease;
    }
    .reg-terms a:hover { color: var(--reg-crimson-hover); text-decoration: underline; }

    .reg-submit-row {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 1rem; margin-top: 1.5rem;
    }
    .reg-signin-link { font-size: 0.8rem; color: var(--reg-ink-muted); }
    .reg-signin-link a {
        color: var(--reg-crimson); font-weight: 600;
        text-decoration: none; margin-left: 0.25rem;
        transition: color 0.2s ease;
    }
    .reg-signin-link a:hover { color: var(--reg-crimson-hover); text-decoration: underline; }

    .reg-submit {
        background: var(--reg-crimson); color: #fff; border: none;
        border-radius: 999px; padding: 0.95rem 1.8rem;
        font-size: 0.72rem; letter-spacing: 0.24em; text-transform: uppercase;
        font-weight: 700; display: inline-flex; align-items: center; gap: 0.6rem;
        box-shadow: 0 8px 20px rgba(158, 42, 36, 0.28);
        transition: all 0.3s var(--reg-ease-out); cursor: pointer;
        position: relative; overflow: hidden;
    }
    .reg-submit::before {
        content: ''; position: absolute; inset: 0;
        background: linear-gradient(120deg, transparent 30%, rgba(255,255,255,0.25) 50%, transparent 70%);
        transform: translateX(-100%); transition: transform 0.8s ease;
    }
    .reg-submit:hover {
        background: var(--reg-crimson-hover); transform: translateY(-2px);
        box-shadow: 0 12px 26px rgba(158, 42, 36, 0.34); color: #fff;
    }
    .reg-submit:hover::before { transform: translateX(100%); }
    .reg-submit:disabled { opacity: 0.7; transform: none; cursor: wait; }

    .reg-alert {
        border-radius: 12px; padding: 0.85rem 1rem;
        font-size: 0.82rem; margin-bottom: 1.5rem;
        display: flex; align-items: flex-start; gap: 0.6rem; line-height: 1.55;
    }
    .reg-alert i { flex-shrink: 0; margin-top: 0.1rem; }
    .reg-alert-danger { background: #fef5f4; border: 1px solid #f5c8c4; color: var(--reg-crimson); }
    .reg-alert ul { margin: 0.35rem 0 0; padding-left: 1.1rem; }
    .reg-alert ul li { margin-bottom: 0.2rem; }
    .reg-alert ul li:last-child { margin-bottom: 0; }

    .reg-trust-bar {
        display: flex; justify-content: center; align-items: center;
        flex-wrap: wrap; gap: 0; margin-top: 2rem; padding-top: 1.5rem;
        border-top: 1px solid var(--reg-border);
        font-size: 0.72rem; color: var(--reg-ink-muted);
    }
    .reg-trust-bar span {
        display: inline-flex; align-items: center; gap: 0.4rem;
        padding: 0 1rem; position: relative;
    }
    .reg-trust-bar span:not(:last-child)::after {
        content: ''; position: absolute; right: 0; top: 50%;
        transform: translateY(-50%); width: 1px; height: 12px;
        background: var(--reg-border);
    }
    .reg-trust-bar i { color: #198754; font-size: 0.85rem; }

    @media (max-width: 575px) {
        .reg-submit-row { flex-direction: column-reverse; align-items: stretch; }
        .reg-submit { justify-content: center; }
        .reg-signin-link { text-align: center; }
        .reg-trust-bar span { padding: 0.4rem 0.6rem; }
        .reg-trust-bar span::after { display: none; }
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.01ms !important;
            transition-duration: 0.01ms !important;
        }
        .reg-form-wrap { animation: none; }
    }
</style>
@endpush

@section('content')
<div class="reg-page">
    <div class="reg-split">

        <aside class="reg-visual d-none d-lg-flex">
            <div>
                <a href="{{ url('/') }}" class="reg-brand mb-5">SALONPRO</a>

                <h2 class="reg-visual-headline">
                    Run your salon like<br>
                    a <em>modern business</em>.
                </h2>

                <p class="mb-4" style="color: rgba(255,255,255,0.65); line-height: 1.7; max-width: 340px; font-size: 0.85rem;">
                    Join thousands of salon owners who use SalonPro to manage bookings, stylists, and clients — all in one calm workspace.
                </p>

                <ul class="reg-feature-list">
                    <li><i class="bi bi-calendar-check"></i><span>Accept online bookings 24/7 — no phone calls</span></li>
                    <li><i class="bi bi-people"></i><span>Manage your team, schedules, and commissions</span></li>
                    <li><i class="bi bi-graph-up-arrow"></i><span>Track revenue, retention, and client history</span></li>
                    <li><i class="bi bi-phone"></i><span>Automatic SMS &amp; email reminders for clients</span></li>
                </ul>
            </div>

            <div>
                <div class="reg-avatar-stack d-flex mb-2">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80" alt="Salon owner">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80" alt="Salon owner">
                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=100&q=80" alt="Salon owner">
                    <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=100&q=80" alt="Salon owner">
                </div>
                <p class="mb-0" style="color: rgba(255,255,255,0.6); font-size: 0.75rem;">
                    Trusted by <strong style="color: var(--reg-gold);">2,400+</strong> salon owners across India
                </p>
            </div>
        </aside>

        <main class="reg-form-panel">
            <div class="reg-form-wrap">

                <a href="{{ url('/') }}" class="reg-brand d-lg-none mb-4" style="color: var(--reg-charcoal);">SALONPRO</a>

                <div class="reg-header">
                    <div class="reg-eyebrow">Get started free</div>
                    <h1 class="reg-title">List your <em>salon</em>.</h1>
                    <p class="reg-subtitle">Free to join. No credit card. Takes 2 minutes.</p>
                </div>

                @if($errors->any())
                    <div class="reg-alert reg-alert-danger" role="alert" aria-live="assertive">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>
                            <strong>Please fix the following:</strong>
                            <ul>
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <!-- <form method="POST" action="{{ route('register.store') }}" id="registerForm" novalidate> -->
                <form method="POST" id="registerForm" novalidate>
                    @csrf

                    {{-- SECTION 1: OWNER --}}
                    <div class="reg-section">
                        <div class="reg-section-head">
                            <span class="badge-num">1</span> Your account
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="owner_name" class="form-label">Full Name <span class="req">*</span></label>
                                <input type="text" id="owner_name" name="owner_name"
                                       class="reg-input @error('owner_name') is-invalid @enderror"
                                       value="{{ old('owner_name') }}" placeholder="Priya Sharma" required autocomplete="name"
                                       aria-describedby="@error('owner_name') owner_name-error @enderror">
                                @error('owner_name')<span class="reg-error-text" id="owner_name-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address <span class="req">*</span></label>
                                <input type="email" id="email" name="email"
                                       class="reg-input @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" placeholder="you@yoursalon.com" required autocomplete="email"
                                       aria-describedby="@error('email') email-error @enderror">
                                @error('email')<span class="reg-error-text" id="email-error">{{ $message }}</span>@enderror
                                <div class="reg-pw-hint" style="margin-top: 0.4rem;">
                                    We'll send a verification link to this email.
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="owner_phone" class="form-label">Phone <span class="req">*</span></label>
                                <input type="tel" id="owner_phone" name="owner_phone"
                                       class="reg-input @error('owner_phone') is-invalid @enderror"
                                       value="{{ old('owner_phone') }}" placeholder="+91 98765 43210" required autocomplete="tel"
                                       aria-describedby="@error('owner_phone') owner_phone-error @enderror">
                                @error('owner_phone')<span class="reg-error-text" id="owner_phone-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label">Password <span class="req">*</span></label>
                                <div class="reg-pw-wrap">
                                    <input type="password" id="password" name="password"
                                           class="reg-input @error('password') is-invalid @enderror"
                                           placeholder="Min. 8 characters" minlength="8" required autocomplete="new-password"
                                           aria-describedby="@error('password') password-error @enderror">
                                    <button type="button" class="reg-pw-toggle" data-target="password" aria-label="Show password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="reg-pw-strength" id="pwStrength" data-level="0">
                                    <div class="reg-pw-bar"></div><div class="reg-pw-bar"></div>
                                    <div class="reg-pw-bar"></div><div class="reg-pw-bar"></div>
                                </div>
                                <div class="reg-pw-hint">Mix letters, numbers &amp; symbols</div>
                                @error('password')<span class="reg-error-text" id="password-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="col-12">
                                <label for="password_confirmation" class="form-label">Confirm Password <span class="req">*</span></label>
                                <div class="reg-pw-wrap">
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                           class="reg-input" placeholder="Re-enter password" required autocomplete="new-password">
                                    <button type="button" class="reg-pw-toggle" data-target="password_confirmation" aria-label="Show password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 2: SALON --}}
                    <div class="reg-section">
                        <div class="reg-section-head">
                            <span class="badge-num">2</span> Your salon
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="business_name" class="form-label">Salon Name <span class="req">*</span></label>
                                <input type="text" id="business_name" name="business_name"
                                       class="reg-input @error('business_name') is-invalid @enderror"
                                       value="{{ old('business_name') }}" placeholder="Glow Studio" required autocomplete="organization"
                                       aria-describedby="@error('business_name') business_name-error @enderror">
                                @error('business_name')<span class="reg-error-text" id="business_name-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="col-12">
                                <label for="address" class="form-label">Address <span class="req">*</span></label>
                                <input type="text" id="address" name="address"
                                       class="reg-input @error('address') is-invalid @enderror"
                                       value="{{ old('address') }}" placeholder="120 Studio Avenue, Central District" required autocomplete="street-address"
                                       aria-describedby="@error('address') address-error @enderror">
                                @error('address')<span class="reg-error-text" id="address-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="city" class="form-label">City <span class="req">*</span></label>
                                <input type="text" id="city" name="city"
                                       class="reg-input @error('city') is-invalid @enderror"
                                       value="{{ old('city') }}" placeholder="Mumbai" required
                                       aria-describedby="@error('city') city-error @enderror">
                                @error('city')<span class="reg-error-text" id="city-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="timezone" class="form-label">Timezone <span class="req">*</span></label>
                                <select id="timezone" name="timezone" class="reg-input" required>
                                    <option value="Asia/Kolkata" @selected(old('timezone', 'Asia/Kolkata') === 'Asia/Kolkata')>Asia/Kolkata (IST)</option>
                                    <option value="Asia/Dubai" @selected(old('timezone') === 'Asia/Dubai')>Asia/Dubai (GST)</option>
                                    <option value="Europe/London" @selected(old('timezone') === 'Europe/London')>Europe/London (GMT)</option>
                                    <option value="America/New_York" @selected(old('timezone') === 'America/New_York')>America/New_York (EST)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Terms --}}
                    <div class="reg-terms">
                        <input type="checkbox" name="terms" id="terms" required>
                        <label for="terms">
                            I agree to the <a href="#" target="_blank">Terms of Service</a> and
                            <a href="#" target="_blank">Privacy Policy</a>, and confirm I'm authorized to register this business.
                        </label>
                    </div>

                    {{-- Submit --}}
                    <div class="reg-submit-row">
                        <div class="reg-signin-link">
                            Already have an account? <a href="{{ route('login') }}">Sign in</a>
                        </div>
                        <button type="submit" class="reg-submit" id="submitBtn">
                            <span class="btn-label">Create my salon</span>
                            <i class="bi bi-arrow-right btn-arrow"></i>
                        </button>
                    </div>
                </form>

                {{-- Trust bar --}}
                <div class="reg-trust-bar">
                    <span><i class="bi bi-shield-check"></i> Secure &amp; encrypted</span>
                    <span><i class="bi bi-envelope-check"></i> Email verified</span>
                    <span><i class="bi bi-x-circle"></i> Cancel anytime</span>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {

        /* ============================================================
           TOGGLE PASSWORD VISIBILITY
        ============================================================ */
        $('.reg-pw-toggle').on('click', function () {
            const $btn   = $(this);
            const $input = $('#' + $btn.data('target'));
            const $icon  = $btn.find('i');
            const isPw   = $input.attr('type') === 'password';

            $input.attr('type', isPw ? 'text' : 'password');
            $icon.toggleClass('bi-eye', !isPw).toggleClass('bi-eye-slash', isPw);
            $btn.attr('aria-label', isPw ? 'Hide password' : 'Show password');
        });


        /* ============================================================
           PASSWORD STRENGTH METER
        ============================================================ */
        $('#password').on('input', function () {
            const val = $(this).val() || '';
            let score = 0;
            if (val.length >= 8) score++;
            if (/[a-z]/.test(val) && /[A-Z]/.test(val)) score++;
            if (/\d/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;
            $('#pwStrength').attr('data-level', score);
        });


        /* ============================================================
           CLIENT-SIDE VALIDATION HELPERS
        ============================================================ */

        // Add error under a field
        function setFieldError($field, message) {
            $field.addClass('is-invalid');
            const errorId = $field.attr('id') + '-client-error';
            // Remove old client error for this field
            $('#' + errorId).remove();
            if (message) {
                $field.after('<span class="reg-error-text" id="' + errorId + '">' + message + '</span>');
            }
        }

        // Clear error from a field
        function clearFieldError($field) {
            $field.removeClass('is-invalid');
            $('#' + $field.attr('id') + '-client-error').remove();
        }

        // Clear error on input
        $('#registerForm').on('input change', '.reg-input', function () {
            clearFieldError($(this));
        });

        // Smooth scroll to first invalid field
        function scrollToFirstError() {
            const $first = $('.reg-input.is-invalid').first();
            if ($first.length) {
                $('html, body').animate({
                    scrollTop: $first.offset().top - 120
                }, 400);
                setTimeout(() => $first.trigger('focus'), 450);
            }
        }


        /* ============================================================
           VALIDATION — run every field check, return true if all pass
        ============================================================ */
        function validateForm() {
            let valid = true;

            // Clear all client errors first
            $('#registerForm .reg-input').each(function () {
                clearFieldError($(this));
            });

            // ---------- Owner name ----------
            const $ownerName = $('#owner_name');
            const ownerNameVal = $.trim($ownerName.val());
            if (!ownerNameVal) {
                setFieldError($ownerName, 'Full name is required.');
                valid = false;
            } else if (ownerNameVal.length < 2) {
                setFieldError($ownerName, 'Name must be at least 2 characters.');
                valid = false;
            } else if (ownerNameVal.length > 120) {
                setFieldError($ownerName, 'Name must be less than 120 characters.');
                valid = false;
            } else if (!/^[a-zA-Z\s.'-]+$/.test(ownerNameVal)) {
                setFieldError($ownerName, 'Name can only contain letters, spaces, dots, hyphens, and apostrophes.');
                valid = false;
            }

            // ---------- Email ----------
            const $email = $('#email');
            const emailVal = $.trim($email.val());
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
            if (!emailVal) {
                setFieldError($email, 'Email address is required.');
                valid = false;
            } else if (!emailRegex.test(emailVal)) {
                setFieldError($email, 'Please enter a valid email address (e.g. you@example.com).');
                valid = false;
            } else if (emailVal.length > 150) {
                setFieldError($email, 'Email must be less than 150 characters.');
                valid = false;
            }

            // ---------- Phone ----------
            const $phone = $('#owner_phone');
            const phoneVal = $.trim($phone.val());
            // Strip common separators for length check
            const phoneDigits = phoneVal.replace(/[\s\-().+]/g, '');
            if (!phoneVal) {
                setFieldError($phone, 'Phone number is required.');
                valid = false;
            } else if (!/^[0-9+\s\-().]+$/.test(phoneVal)) {
                setFieldError($phone, 'Phone can only contain digits, spaces, +, -, (, ).');
                valid = false;
            } else if (phoneDigits.length < 10) {
                setFieldError($phone, 'Phone must have at least 10 digits.');
                valid = false;
            } else if (phoneDigits.length > 15) {
                setFieldError($phone, 'Phone must be at most 15 digits.');
                valid = false;
            }

            // ---------- Password ----------
            const $password = $('#password');
            const pwdVal = $password.val() || '';
            if (!pwdVal) {
                setFieldError($password, 'Password is required.');
                valid = false;
            } else if (pwdVal.length < 8) {
                setFieldError($password, 'Password must be at least 8 characters.');
                valid = false;
            } else if (!/[a-zA-Z]/.test(pwdVal)) {
                setFieldError($password, 'Password must contain at least one letter.');
                valid = false;
            } else if (!/\d/.test(pwdVal)) {
                setFieldError($password, 'Password must contain at least one number.');
                valid = false;
            }

            // ---------- Confirm password ----------
            const $confirm = $('#password_confirmation');
            const confirmVal = $confirm.val() || '';
            if (!confirmVal) {
                setFieldError($confirm, 'Please confirm your password.');
                valid = false;
            } else if (confirmVal !== pwdVal) {
                setFieldError($confirm, 'Passwords do not match.');
                valid = false;
            }

            // ---------- Salon name ----------
            const $biz = $('#business_name');
            const bizVal = $.trim($biz.val());
            if (!bizVal) {
                setFieldError($biz, 'Salon name is required.');
                valid = false;
            } else if (bizVal.length < 2) {
                setFieldError($biz, 'Salon name must be at least 2 characters.');
                valid = false;
            } else if (bizVal.length > 150) {
                setFieldError($biz, 'Salon name must be less than 150 characters.');
                valid = false;
            }

            // ---------- Address ----------
            const $address = $('#address');
            const addressVal = $.trim($address.val());
            if (!addressVal) {
                setFieldError($address, 'Address is required.');
                valid = false;
            } else if (addressVal.length > 255) {
                setFieldError($address, 'Address must be less than 255 characters.');
                valid = false;
            }

            // ---------- City ----------
            const $city = $('#city');
            const cityVal = $.trim($city.val());
            if (!cityVal) {
                setFieldError($city, 'City is required.');
                valid = false;
            } else if (cityVal.length > 100) {
                setFieldError($city, 'City must be less than 100 characters.');
                valid = false;
            }

            // ---------- Timezone ----------
            const $tz = $('#timezone');
            if (!$tz.val()) {
                setFieldError($tz, 'Please select your timezone.');
                valid = false;
            }

            // ---------- Terms ----------
            if (!$('#terms').is(':checked')) {
                // No visual error class — terms is a checkbox, not .reg-input
                const $termsLabel = $('.reg-terms label');
                if (!$('#terms-client-error').length) {
                    $termsLabel.after('<span class="reg-error-text d-block mt-1" id="terms-client-error" style="color:#dc3545;">You must accept the Terms of Service and Privacy Policy.</span>');
                }
                valid = false;
            } else {
                $('#terms-client-error').remove();
            }

            return valid;
        }


        /* ============================================================
           SUBMIT — validate, then POST via AJAX
        ============================================================ */
        $('#registerForm').on('submit', function (e) {
            e.preventDefault();

            // 1. Client-side validation
            if (!validateForm()) {
                scrollToFirstError();
                return;
            }

            // // 2. Prepare button
            const $btn   = $('#submitBtn');
            const $label = $btn.find('.btn-label');
            const $arrow = $btn.find('.btn-arrow');

            $btn.prop('disabled', true);
            $label.text('Creating your salon...');
            $arrow.removeClass('bi-arrow-right').addClass('spinner-border spinner-border-sm');

            // // Remove any prior server error alert
            $('.reg-alert[data-server-error]').remove();

            // // 3. Build payload
            const payload = {
                owner_name:            $.trim($('#owner_name').val()),
                email:                 $.trim($('#email').val()),
                owner_phone:           $.trim($('#owner_phone').val()),
                password:              $('#password').val(),
                password_confirmation: $('#password_confirmation').val(),
                business_name:         $.trim($('#business_name').val()),
                address:               $.trim($('#address').val()),
                city:                  $.trim($('#city').val()),
                timezone:              $('#timezone').val(),
                terms:                 $('#terms').is(':checked') ? 1 : 0,
            };

            // 4. POST via AJAX
            $.ajax({
                url: "{{ route('register.store') }}",
                method: 'POST',
                data: payload,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json',
                },
                dataType: 'json',
            })
            .done(function (res) {
                // Success — usually Laravel returns a redirect; you can either:
                //   a) follow res.redirect if your controller returns JSON, or
                //   b) reload the page (Laravel's redirect would be followed automatically)
                if (res && res.redirect) {
                    window.location.href = res.redirect;
                } else {
                    // Fallback: if controller returns the page, just reload
                    window.location.reload();
                }
            })
            .fail(function (xhr) {
                // Restore button
                $btn.prop('disabled', false);
                $label.text('Create my salon');
                $arrow.removeClass('spinner-border spinner-border-sm').addClass('bi-arrow-right');

                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    // Laravel validation errors — map them to fields
                    const errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach(function (field) {
                        const $field = $('#' + field);
                        if ($field.length) {
                            const msg = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
                            setFieldError($field, msg);
                        }
                    });
                    scrollToFirstError();
                } else {
                    // Generic server error
                    const message = (xhr.responseJSON && xhr.responseJSON.message)
                        ? xhr.responseJSON.message
                        : 'Something went wrong. Please try again.';

                    const $alert = $(
                        '<div class="reg-alert reg-alert-danger" data-server-error role="alert">'
                        + '<i class="bi bi-exclamation-triangle-fill"></i>'
                        + '<div>' + message + '</div>'
                        + '</div>'
                    );
                    $('.reg-header').after($alert);
                    $('html, body').animate({ scrollTop: $alert.offset().top - 100 }, 400);
                }
            });
        });
    });
</script>
@endpush