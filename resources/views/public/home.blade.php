@extends('layouts.auth')

@section('title', ($salon->name ?? 'SalonPro') . ' — Salon & Beauty Parlour')

@push('styles')
{{-- Lenis smooth scroll --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.css">

<style>
    /* ================================================================
       DESIGN TOKENS
    ================================================================ */
    :root {
        --ink: #0a0908;
        --ink-soft: #14110f;
        --ink-raised: #1c1815;
        --bone: #f2ebe2;
        --bone-dim: #b8a99c;
        --bone-faint: #6b5f55;
        --gold: #c9a86a;
        --gold-bright: #e0c28a;
        --gold-dim: rgba(201,168,106,0.35);
        --hairline: rgba(242,235,226,0.12);
        --hairline-soft: rgba(242,235,226,0.06);

        --serif: 'Cormorant Garamond', serif;
        --sans: 'Plus Jakarta Sans', sans-serif;

        --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
        --ease-in-out: cubic-bezier(0.65, 0, 0.35, 1);
    }

    /* ================================================================
       BASE
    ================================================================ */
    ::selection { background: var(--gold); color: var(--ink); }
    html { -webkit-font-smoothing: antialiased; }
    body {
        background: var(--ink);
        color: var(--bone);
        font-family: var(--sans);
        overflow-x: hidden;
        cursor: none;
    }
    body.no-cursor-reveal { cursor: auto; }
    a, button, .cursor-grow { cursor: none; }

    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: var(--ink); }
    ::-webkit-scrollbar-thumb { background: var(--bone-faint); border-radius: 3px; }
    ::-webkit-scrollbar-thumb:hover { background: var(--gold); }

    /* ================================================================
       PRELOADER
    ================================================================ */
    .preloader {
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: var(--ink);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: opacity 0.8s var(--ease-out), visibility 0.8s;
    }
    .preloader.loaded {
        opacity: 0;
        visibility: hidden;
    }
    .preloader-brand {
        font-family: var(--serif);
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 500;
        letter-spacing: 0.14em;
        color: var(--bone);
        opacity: 0;
        animation: preloaderFade 1.2s var(--ease-out) 0.2s forwards;
    }
    @keyframes preloaderFade {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ================================================================
       CUSTOM CURSOR
    ================================================================ */
    .cursor-dot,
    .cursor-ring {
        position: fixed;
        top: 0;
        left: 0;
        pointer-events: none;
        z-index: 9998;
        transform: translate(-50%, -50%);
        will-change: transform;
    }
    .cursor-dot {
        width: 6px;
        height: 6px;
        background: var(--gold);
        border-radius: 50%;
        transition: opacity 0.2s ease, transform 0.05s linear;
    }
    .cursor-ring {
        width: 36px;
        height: 36px;
        border: 1px solid var(--gold-dim);
        border-radius: 50%;
        transition: width 0.35s var(--ease-out), height 0.35s var(--ease-out),
                    border-color 0.35s ease, opacity 0.2s ease;
    }
    .cursor-ring.grow {
        width: 64px;
        height: 64px;
        border-color: var(--gold);
    }
    body.no-cursor-reveal .cursor-dot,
    body.no-cursor-reveal .cursor-ring { opacity: 0; }

    @media (hover: none) {
        .cursor-dot, .cursor-ring { display: none; }
        body, a, button { cursor: auto !important; }
    }

    /* ================================================================
       NAVIGATION
    ================================================================ */
    .nav-fixed {
        position: fixed;
        inset: 0 0 auto 0;
        z-index: 100;
        padding: 1.4rem clamp(1.2rem, 4vw, 3rem);
        display: flex;
        align-items: center;
        justify-content: space-between;
        mix-blend-mode: difference;
        transition: transform 0.5s var(--ease-out);
    }
    .nav-fixed.hidden { transform: translateY(-100%); }

    .nav-brand {
        font-family: var(--serif);
        font-size: 1.3rem;
        font-weight: 600;
        letter-spacing: 0.14em;
        color: #fff;
        text-decoration: none;
    }
    .nav-links a {
        color: #fff;
        text-decoration: none;
        font-size: 0.72rem;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        font-weight: 500;
        position: relative;
        padding: 0.4rem 0;
    }
    .nav-links a::after {
        content: '';
        position: absolute;
        left: 0; right: 0; bottom: 0;
        height: 1px;
        background: currentColor;
        transform: scaleX(0);
        transform-origin: right;
        transition: transform 0.45s var(--ease-out);
    }
    .nav-links a:hover::after {
        transform: scaleX(1);
        transform-origin: left;
    }
    .nav-cta {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #fff;
        text-decoration: none;
        font-size: 0.72rem;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        font-weight: 600;
        padding: 0.55rem 1.1rem;
        border: 1px solid rgba(255,255,255,0.4);
        border-radius: 999px;
        transition: all 0.35s var(--ease-out);
    }
    .nav-cta:hover {
        background: #fff;
        color: var(--ink);
        border-color: #fff;
    }

    /* ================================================================
       TYPOGRAPHY (custom — Tailwind handles the rest)
    ================================================================ */
    .display-huge {
        font-family: var(--serif);
        font-weight: 500;
        font-size: clamp(3.6rem, 9.5vw, 9rem);
        line-height: 0.92;
        letter-spacing: -0.03em;
    }
    .display-large {
        font-family: var(--serif);
        font-weight: 500;
        font-size: clamp(2.6rem, 5.5vw, 4.5rem);
        line-height: 1.02;
        letter-spacing: -0.02em;
    }
    .display-mid {
        font-family: var(--serif);
        font-weight: 500;
        font-size: clamp(1.8rem, 3.2vw, 2.8rem);
        line-height: 1.1;
        letter-spacing: -0.01em;
    }
    .display-huge em, .display-large em, .display-mid em {
        font-style: italic;
        color: var(--gold);
    }
    .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.9rem;
        font-size: 0.68rem;
        font-weight: 500;
        letter-spacing: 0.32em;
        text-transform: uppercase;
        color: var(--bone-dim);
    }
    .eyebrow::before { content: ''; width: 32px; height: 1px; background: currentColor; }
    .eyebrow.gold { color: var(--gold); }
    .lead {
        font-size: clamp(0.95rem, 1.1vw, 1.05rem);
        line-height: 1.7;
        color: var(--bone-dim);
    }

    /* ================================================================
       HERO
    ================================================================ */
    .hero {
        position: relative;
        min-height: 100vh;
        display: flex;
        align-items: flex-end;
        overflow: hidden;
        background: var(--ink);
    }
    .hero-bg {
        position: absolute;
        inset: 0;
        z-index: 0;
        will-change: transform;
    }
    .hero-bg img {
        width: 100%; height: 100%;
        object-fit: cover;
        opacity: 0.42;
        filter: contrast(1.08) saturate(0.9);
    }
    .hero-bg::after {
        content: '';
        position: absolute; inset: 0;
        background:
            linear-gradient(180deg, rgba(10,9,8,0.75) 0%, rgba(10,9,8,0.2) 35%, rgba(10,9,8,0.55) 75%, var(--ink) 100%),
            radial-gradient(circle at 70% 20%, rgba(201,168,106,0.14), transparent 55%);
    }
    .hero-content {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1500px;
        margin: 0 auto;
    }
    .hero-meta {
        border-top: 1px solid var(--hairline);
        padding-top: 1.5rem;
    }
    .hero-meta-label {
        font-size: 0.64rem;
        letter-spacing: 0.28em;
        text-transform: uppercase;
        color: var(--bone-faint);
        margin-bottom: 0.3rem;
    }
    .hero-meta-value {
        font-family: var(--serif);
        font-size: 1.6rem;
        font-weight: 500;
        color: var(--bone);
        line-height: 1;
    }
    .hero-scroll {
        position: absolute;
        bottom: 1.5rem;
        left: 50%;
        transform: translateX(-50%);
        z-index: 3;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.6rem;
        letter-spacing: 0.3em;
        text-transform: uppercase;
        color: var(--bone-faint);
        animation: scrollBounce 2.4s ease-in-out infinite;
    }
    .hero-scroll::after {
        content: '';
        width: 1px;
        height: 36px;
        background: linear-gradient(180deg, var(--bone-faint), transparent);
    }
    @keyframes scrollBounce {
        0%, 100% { transform: translateX(-50%) translateY(0); opacity: 0.7; }
        50% { transform: translateX(-50%) translateY(6px); opacity: 1; }
    }

    /* ================================================================
       BUTTONS
    ================================================================ */
    .btn-ghost {
        display: inline-flex;
        align-items: center;
        gap: 0.7rem;
        padding: 0.9rem 1.6rem;
        font-size: 0.72rem;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        font-weight: 600;
        text-decoration: none;
        color: var(--bone);
        border: 1px solid var(--hairline);
        border-radius: 999px;
        transition: all 0.35s var(--ease-out);
        background: transparent;
    }
    .btn-ghost:hover { background: var(--bone); color: var(--ink); border-color: var(--bone); }

    .btn-gold {
        display: inline-flex;
        align-items: center;
        gap: 0.7rem;
        padding: 0.9rem 1.8rem;
        font-size: 0.72rem;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        font-weight: 600;
        text-decoration: none;
        color: var(--ink);
        background: var(--gold);
        border: 1px solid var(--gold);
        border-radius: 999px;
        transition: all 0.35s var(--ease-out);
    }
    .btn-gold:hover {
        background: var(--gold-bright);
        border-color: var(--gold-bright);
        transform: translateY(-2px);
    }

    /* ================================================================
       SERVICES (editorial rows)
    ================================================================ */
    .service-row {
        display: grid;
        grid-template-columns: 60px 1fr auto;
        gap: 1.5rem;
        align-items: center;
        padding: clamp(1.5rem, 3vw, 2.4rem) 0;
        border-bottom: 1px solid var(--hairline);
        text-decoration: none;
        color: var(--bone);
        cursor: none;
        position: relative;
        overflow: hidden;
        transition: padding 0.6s var(--ease-out);
    }
    @media (min-width: 768px) {
        .service-row { grid-template-columns: 90px 1fr auto auto; }
    }
    .service-row::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, var(--ink-raised), var(--ink-soft));
        transform: scaleY(0);
        transform-origin: bottom;
        transition: transform 0.55s var(--ease-out);
        z-index: 0;
    }
    .service-row:hover::before { transform: scaleY(1); transform-origin: top; }
    .service-row > * { position: relative; z-index: 1; }
    .service-row:hover { padding-left: 1.5rem; padding-right: 1.5rem; }
    .service-num {
        font-family: var(--serif);
        font-size: 1.1rem;
        color: var(--bone-faint);
        transition: color 0.3s ease;
    }
    .service-row:hover .service-num { color: var(--gold); }
    .service-title {
        font-family: var(--serif);
        font-size: clamp(1.4rem, 2.6vw, 2.2rem);
        font-weight: 500;
        line-height: 1.1;
        margin: 0;
        color: var(--bone);
    }
    .service-price {
        font-family: var(--serif);
        font-size: clamp(1rem, 1.6vw, 1.4rem);
        color: var(--bone-dim);
        white-space: nowrap;
    }
    .service-arrow {
        width: 42px; height: 42px;
        border-radius: 50%;
        border: 1px solid var(--hairline);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--bone);
        font-size: 0.85rem;
        transition: all 0.35s var(--ease-out);
    }
    .service-row:hover .service-arrow {
        background: var(--gold);
        color: var(--ink);
        border-color: var(--gold);
        transform: rotate(-45deg);
    }

    /* ================================================================
       BOOKING
    ================================================================ */
    .booking-wrap {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0;
        background: var(--ink-soft);
        border: 1px solid var(--hairline);
        overflow: hidden;
    }
    @media (min-width: 992px) {
        .booking-wrap { grid-template-columns: 1fr 1fr; }
    }
    .booking-visual {
        position: relative;
        min-height: 420px;
        overflow: hidden;
        background: var(--ink-raised);
    }
    .booking-visual img {
        width: 100%; height: 100%;
        object-fit: cover;
        opacity: 0.55;
        filter: contrast(1.1) grayscale(0.3);
    }
    .booking-visual::after {
        content: '';
        position: absolute; inset: 0;
        background: linear-gradient(180deg, rgba(10,9,8,0.1) 0%, rgba(10,9,8,0.85) 100%);
    }
    .booking-visual-content {
        position: absolute;
        inset: auto 0 0 0;
        padding: 2.5rem;
        z-index: 2;
    }
    .hours-line {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        padding-bottom: 0.7rem;
        border-bottom: 1px solid var(--hairline-soft);
        font-size: 0.85rem;
    }
    .hours-line .day { color: var(--bone-faint); letter-spacing: 0.05em; }
    .hours-line .time { color: var(--bone); font-family: var(--serif); font-size: 1rem; }
    .hours-line.closed .time { color: var(--gold); }

    /* Calendar */
    .calendar-panel {
        background: var(--ink-raised);
        border: 1px solid var(--hairline);
        padding: 1.5rem;
    }
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 4px;
    }
    .calendar-day-label {
        font-size: 0.6rem;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: var(--bone-faint);
        text-align: center;
        padding-bottom: 0.6rem;
        font-weight: 500;
    }
    .calendar-date {
        aspect-ratio: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: var(--serif);
        font-size: 0.92rem;
        color: var(--bone);
        cursor: none;
        border-radius: 2px;
        transition: all 0.2s ease;
    }
    .calendar-date:hover:not(.disabled) { background: var(--ink-soft); color: var(--gold); }
    .calendar-date.active { background: var(--gold); color: var(--ink); font-weight: 700; }
    .calendar-date.disabled { color: var(--bone-faint); cursor: not-allowed; opacity: 0.4; }
    .cal-nav {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px; height: 28px;
        border: 1px solid var(--hairline);
        background: transparent;
        color: var(--bone);
        border-radius: 50%;
        transition: all 0.2s ease;
        font-size: 0.7rem;
        cursor: none;
    }
    .cal-nav:hover { background: var(--gold); color: var(--ink); border-color: var(--gold); }

    /* Form fields override Bootstrap */
    .booking-form .form-control,
    .booking-form .form-select {
        background: transparent !important;
        border: none !important;
        border-bottom: 1px solid var(--hairline) !important;
        border-radius: 0 !important;
        color: var(--bone) !important;
        font-family: var(--sans);
        font-size: 0.95rem;
        padding: 0.65rem 0;
        transition: border-color 0.35s ease;
    }
    .booking-form .form-control:focus,
    .booking-form .form-select:focus {
        background: transparent !important;
        border-bottom-color: var(--gold) !important;
        box-shadow: none !important;
        color: var(--bone) !important;
    }
    .booking-form .form-control::placeholder { color: var(--bone-faint); }
    .booking-form .form-select option { background: var(--ink-raised); color: var(--bone); }
    .booking-form label {
        display: block;
        font-size: 0.62rem;
        letter-spacing: 0.28em;
        text-transform: uppercase;
        color: var(--bone-faint);
        margin-bottom: 0.5rem;
        font-weight: 500;
    }
    .booking-form .form-select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23b8a99c' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10z'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 0 center !important;
        padding-right: 1.5rem !important;
        appearance: none;
    }

    .btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 0.7rem;
        background: var(--gold);
        color: var(--ink);
        border: none;
        padding: 1rem 2rem;
        font-size: 0.7rem;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        font-weight: 700;
        border-radius: 999px;
        transition: all 0.35s var(--ease-out);
        cursor: none;
    }
    .btn-submit:hover { background: var(--gold-bright); transform: translateY(-2px); }
    .btn-submit:disabled { opacity: 0.5; cursor: wait; transform: none; }

    /* ================================================================
       PRODUCTS
    ================================================================ */
    .product-tile {
        position: relative;
        background: var(--ink-raised);
        border: 1px solid var(--hairline);
        padding: 1.5rem;
        transition: all 0.4s var(--ease-out);
        overflow: hidden;
        cursor: none;
    }
    .product-tile::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 50% 0%, rgba(201,168,106,0.1), transparent 60%);
        opacity: 0;
        transition: opacity 0.4s ease;
    }
    .product-tile:hover { border-color: var(--gold-dim); }
    .product-tile:hover::before { opacity: 1; }
    .product-img-wrap {
        height: 220px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.2rem;
    }
    .product-img-wrap img {
        max-height: 200px;
        object-fit: contain;
        transition: transform 0.5s var(--ease-out);
        filter: contrast(1.05);
    }
    .product-tile:hover .product-img-wrap img { transform: scale(1.05); }

    /* ================================================================
       WHY US
    ================================================================ */
    .why-band {
        background: var(--ink-soft);
        border-top: 1px solid var(--hairline);
        border-bottom: 1px solid var(--hairline);
        position: relative;
        overflow: hidden;
    }
    .why-band::before {
        content: '';
        position: absolute;
        top: 50%; left: -10%;
        width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(201,168,106,0.08), transparent 70%);
        transform: translateY(-50%);
        pointer-events: none;
    }
    .why-item {
        padding: 2.5rem 2rem;
        border-right: 1px solid var(--hairline);
        border-bottom: 1px solid var(--hairline);
        position: relative;
        transition: background 0.4s ease;
    }
    .why-item:hover { background: var(--ink-raised); }
    .why-item-num {
        font-family: var(--serif);
        font-size: 3.5rem;
        font-weight: 500;
        line-height: 1;
        color: var(--bone-faint);
        opacity: 0.35;
        margin-bottom: 1rem;
        transition: color 0.4s ease, opacity 0.4s ease;
    }
    .why-item:hover .why-item-num { color: var(--gold); opacity: 0.9; }

    /* ================================================================
       TEAM
    ================================================================ */
    .team-card {
        position: relative;
        overflow: hidden;
        background: var(--ink-raised);
        cursor: none;
        aspect-ratio: 3 / 4;
    }
    .team-card img {
        width: 100%; height: 100%;
        object-fit: cover;
        filter: grayscale(0.6) contrast(1.1);
        transition: all 0.7s var(--ease-out);
    }
    .team-card:hover img { filter: grayscale(0) contrast(1.05); transform: scale(1.05); }
    .team-card::after {
        content: '';
        position: absolute; inset: 0;
        background: linear-gradient(180deg, transparent 40%, rgba(10,9,8,0.92) 100%);
    }
    .team-info {
        position: absolute;
        inset: auto 0 0 0;
        padding: 1.8rem;
        z-index: 2;
    }

    /* ================================================================
       FOOTER
    ================================================================ */
    .footer {
        background: var(--ink-soft);
        border-top: 1px solid var(--hairline);
    }
    .footer-brand {
        font-family: var(--serif);
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 500;
        letter-spacing: 0.05em;
        line-height: 1;
        color: var(--bone);
    }
    .footer-brand em { color: var(--gold); font-style: italic; }
    .footer-col h6 {
        font-size: 0.64rem;
        letter-spacing: 0.28em;
        text-transform: uppercase;
        color: var(--bone-faint);
        margin-bottom: 1.2rem;
        font-weight: 500;
    }
    .footer-col a, .footer-col p {
        color: var(--bone-dim);
        font-size: 0.85rem;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .footer-col a:hover { color: var(--gold); }

    /* ================================================================
       REVEAL
    ================================================================ */
    .reveal {
        opacity: 0;
        transform: translateY(36px);
        transition: opacity 1s var(--ease-out), transform 1s var(--ease-out);
    }
    .reveal.visible { opacity: 1; transform: translateY(0); }
    .reveal-stagger > * {
        opacity: 0;
        transform: translateY(24px);
        transition: opacity 0.8s var(--ease-out), transform 0.8s var(--ease-out);
    }
    .reveal-stagger.visible > * { opacity: 1; transform: translateY(0); }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.01ms !important;
            transition-duration: 0.01ms !important;
        }
        .reveal, .reveal-stagger > * { opacity: 1; transform: none; }
    }
</style>
@endpush

@section('content')

{{-- ============================================================
     PRELOADER
============================================================ --}}
<div class="preloader" id="preloader">
    <div class="preloader-brand">{{ strtoupper($company->name ?? 'SALONPRO') }}</div>
</div>

{{-- ============================================================
     CUSTOM CURSOR
============================================================ --}}
<div class="cursor-dot" id="cursorDot"></div>
<div class="cursor-ring" id="cursorRing"></div>

{{-- ============================================================
     FIXED NAVIGATION
============================================================ --}}
<nav class="nav-fixed" id="siteNav">
    <a href="{{ url('/') }}" class="nav-brand">{{ strtoupper($company->name ?? 'SALONPRO') }}</a>

    <div class="nav-links d-none d-lg-flex gap-4 align-items-center">
        <a href="#services">Services</a>
        <a href="#booking">Booking</a>
        <a href="#products">Products</a>
        <a href="#team">Team</a>
        <a href="#why-us">Why Us</a>

        @guest
            <a href="{{ route('login') }}" class="nav-login">Login</a>
        @endguest
    </div>

    @auth
        <a href="{{ route('dashboard') }}" class="nav-cta">Dashboard</a>
    @else
        <a href="#booking" class="nav-cta">Book Now</a>
    @endauth
</nav>

{{-- ============================================================
     HERO
============================================================ --}}
<section class="hero" id="home">
    <div class="hero-bg" id="heroBg">
        <img src="{{ asset('images/hero-model.png') }}"
             onerror="this.src='https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=1600&q=80'"
             alt="Salon styling">
    </div>

    <div class="hero-content px-4 px-md-5 pb-5 pb-md-5 pt-5">
        <div class="row g-4 g-lg-5 align-items-end">
            <div class="col-12 col-lg-7">
                <div class="eyebrow gold mb-3 reveal">Est. 2014 — Crafted with care</div>
                <h1 class="display-huge reveal">
                    The art of<br>
                    <em>transformation</em>,<br>
                    refined.
                </h1>
            </div>

            <div class="col-12 col-lg-5">
                <p class="lead mb-4 reveal" style="max-width: 420px;">
                    At {{ $company->name ?? 'SalonPro' }}, every visit begins with a conversation. A world of sophistication, personalized beauty, and stylists who listen — across all our branches.
                </p>

                <div class="hero-actions d-flex flex-wrap gap-3 mb-4 reveal">
                    <a href="#booking" class="btn-gold">
                        Book Appointment <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="#services" class="btn-ghost">Explore Services</a>
                </div>

                <div class="hero-meta d-flex flex-wrap gap-4 reveal">
                    <div>
                        <div class="hero-meta-label">Services</div>
                        <div class="hero-meta-value" data-count="{{ count($services ?? []) ?: 24 }}">0</div>
                    </div>
                    <div>
                        <div class="hero-meta-label">Stylists</div>
                        <div class="hero-meta-value" data-count="{{ count($employees ?? []) ?: 12 }}">0</div>
                    </div>
                    <div>
                        <div class="hero-meta-label">Products</div>
                        <div class="hero-meta-value" data-count="{{ $productsCount ?? 15 }}">0</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="hero-scroll">Scroll</div>
</section>

{{-- ============================================================
     SERVICES
============================================================ --}}
<section class="py-5 px-4 px-md-5" id="services" style="padding-top: clamp(4rem, 10vh, 8rem) !important; padding-bottom: clamp(4rem, 10vh, 8rem) !important;">
    <div class="mx-auto" style="max-width: 1500px;">
        <div class="row g-4 mb-5 align-items-end">
            <div class="col-12 col-lg-8 reveal">
                <div class="eyebrow mb-3">What we offer</div>
                <h2 class="display-large">
                    Signature<br>services, <em>tailored</em>.
                </h2>
            </div>
            <div class="col-12 col-lg-4 reveal">
                <p class="lead mb-0" style="max-width: 400px;">
                    Beyond haircuts — a full range of beauty, spa, and bridal treatments designed around your hair profile and lifestyle.
                </p>
            </div>
        </div>

        <div class="reveal-stagger border-top" style="border-color: var(--hairline) !important;">
            @forelse($services ?? [] as $index => $service)
                <a class="service-row select-service-card"
                   data-service-id="{{ $service->id }}"
                   href="#booking">
                    <span class="service-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="service-title">{{ $service->name }}</h3>
                    <span class="service-price">₹{{ number_format($service->price, 0) }}<span style="color: var(--bone-faint); font-size: 0.7em;"> · {{ $service->duration }}m</span></span>
                    <span class="service-arrow"><i class="bi bi-arrow-up-right"></i></span>
                </a>
            @empty
                @php
                    $fallbackServices = [
                        ['Haircuts','From ₹499','45'],
                        ['Hairstyles','From ₹899','60'],
                        ['Coloring','From ₹1,999','90'],
                        ['Hair Spa','From ₹1,499','75'],
                        ['Bridal','From ₹5,999','180'],
                        ['Skincare','From ₹1,299','60'],
                    ];
                @endphp
                @foreach($fallbackServices as $i => $f)
                    <a class="service-row select-service-card" data-service-id="{{ $i + 1 }}" href="#booking">
                        <span class="service-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="service-title">{{ $f[0] }}</h3>
                        <span class="service-price">{{ $f[1] }}<span style="color: var(--bone-faint); font-size: 0.7em;"> · {{ $f[2] }}m</span></span>
                        <span class="service-arrow"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                @endforeach
            @endforelse
        </div>
    </div>
</section>

{{-- ============================================================
     BOOKING
============================================================ --}}
<section class="py-5 px-4 px-md-5" id="booking" style="background: var(--ink-soft); padding-top: clamp(4rem, 10vh, 8rem) !important; padding-bottom: clamp(4rem, 10vh, 8rem) !important;">
    <div class="mx-auto" style="max-width: 1500px;">
        <div class="row g-4 mb-5 align-items-end">
            <div class="col-12 col-lg-8 reveal">
                <div class="eyebrow gold mb-3">Reserve your slot</div>
                <h2 class="display-large">
                    Booking, made <em>effortless</em>.
                </h2>
            </div>
            <div class="col-12 col-lg-4 reveal">
                <p class="lead mb-0" style="max-width: 400px;">
                    Pick a date, choose your branch and service, and lock your slot in real time across all branches and stylists.
                </p>
            </div>
        </div>

        <div class="booking-wrap reveal">
            {{-- Visual + hours --}}
            <div class="booking-visual">
                <img src="https://images.unsplash.com/photo-1519699047748-de8e457a634e?auto=format&fit=crop&w=1000&q=80" alt="Salon interior">
                <div class="booking-visual-content">
                    <div class="eyebrow gold mb-2">Working Hours</div>
                    <h3 class="display-mid mb-4" style="color: var(--bone);">Open when<br>you <em>need</em> us.</h3>
                    <div class="d-flex flex-column gap-2">
                        <div class="hours-line">
                            <span class="day">Mon – Fri</span>
                            <span class="time">{{ $salon->weekday_hours ?? '9AM – 9PM' }}</span>
                        </div>
                        <div class="hours-line">
                            <span class="day">Saturday</span>
                            <span class="time">{{ $salon->saturday_hours ?? '10AM – 9PM' }}</span>
                        </div>
                        <div class="hours-line closed">
                            <span class="day">Sunday</span>
                            <span class="time">{{ $salon->sunday_hours ?? '10AM – 6PM' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <div class="p-4 p-md-5">
                <div class="mb-4">
                    <h3 class="display-mid mb-2">Reserve your appointment</h3>
                    <p class="lead mb-0" style="font-size: 0.9rem;">Instant slot check across branches and stylists.</p>
                </div>

                <div id="bookingAlert" class="alert d-none py-2 px-3 small mb-3" role="alert"></div>

                {{-- Calendar --}}
                <div class="calendar-panel mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <button type="button" class="cal-nav" id="prevMonthBtn"><i class="bi bi-chevron-left"></i></button>
                        <span class="display-mid" style="font-size: 1.05rem;" id="calendarMonthLabel">December 2026</span>
                        <button type="button" class="cal-nav" id="nextMonthBtn"><i class="bi bi-chevron-right"></i></button>
                    </div>

                    <div class="calendar-grid mb-1">
                        <div class="calendar-day-label">M</div>
                        <div class="calendar-day-label">T</div>
                        <div class="calendar-day-label">W</div>
                        <div class="calendar-day-label">T</div>
                        <div class="calendar-day-label">F</div>
                        <div class="calendar-day-label">S</div>
                        <div class="calendar-day-label">S</div>
                    </div>
                    <div class="calendar-grid" id="calendarDaysContainer"></div>
                </div>

                <form id="publicBookingForm" class="booking-form">
                    @csrf
                    <input type="hidden" name="appointment_date" id="selectedDateInput" value="{{ now()->format('Y-m-d') }}">

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label>Branch</label>
                            <select name="salon_id" id="salonSelect" class="form-select" required>
                                <option value="">Select Branch</option>
                                @forelse($salons ?? [] as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @empty
                                    <option value="1" selected>Main Studio Branch</option>
                                @endforelse
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label>Service</label>
                            <select name="service_id" id="serviceSelect" class="form-select" required>
                                <option value="">Select Service</option>
                                @forelse($services ?? [] as $service)
                                    <option value="{{ $service->id }}">{{ $service->name }} (₹{{ number_format($service->price, 0) }})</option>
                                @empty
                                    <option value="1">Haircut & Styling</option>
                                    <option value="2">Hair Colour</option>
                                    <option value="3">Hair Spa & Facial</option>
                                @endforelse
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label>Stylist</label>
                            <select name="employee_id" id="employeeSelect" class="form-select">
                                <option value="">Any Available Stylist</option>
                                @foreach($employees ?? [] as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label>Time Slot</label>
                            <select name="start_time" id="timeSlotSelect" class="form-select" required>
                                <option value="">Select Time Slot</option>
                                <option value="10:00">10:00 AM</option>
                                <option value="11:30">11:30 AM</option>
                                <option value="13:00">01:00 PM</option>
                                <option value="15:00">03:00 PM</option>
                                <option value="17:00">05:00 PM</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label>Full Name</label>
                            <input type="text" name="customer_name" class="form-control" placeholder="Your name" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label>Phone</label>
                            <input type="tel" name="customer_phone" class="form-control" placeholder="Phone number" required>
                        </div>

                        <div class="col-12">
                            <label>Email (for confirmation)</label>
                            <input type="email" name="customer_email" class="form-control" placeholder="you@example.com">
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mt-4 pt-2">
                        <div style="font-size: 0.7rem; color: var(--bone-faint); letter-spacing: 0.12em;">
                            <i class="bi bi-shield-check" style="color: var(--gold);"></i> Secure & instant confirmation
                        </div>
                        <button type="submit" class="btn-submit" id="submitBookingBtn">
                            Book Appointment <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     PRODUCTS
============================================================ --}}
<section class="py-5 px-4 px-md-5" id="products" style="padding-top: clamp(4rem, 10vh, 8rem) !important; padding-bottom: clamp(4rem, 10vh, 8rem) !important;">
    <div class="mx-auto" style="max-width: 1500px;">
        <div class="row g-4 mb-5 align-items-end">
            <div class="col-12 col-lg-8 reveal">
                <div class="eyebrow mb-3">Salon-grade care</div>
                <h2 class="display-large">
                    Take the <em>salon</em><br>home.
                </h2>
            </div>
            <div class="col-12 col-lg-4 reveal">
                <p class="lead mb-0" style="max-width: 400px;">
                    Formulas recommended by our stylists, delivered to your door. Professional care that extends the salon experience.
                </p>
            </div>
        </div>

        <div class="row g-4 reveal-stagger">
            @forelse($products ?? [] as $product)
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="product-tile">
                        <div class="product-img-wrap">
                            <img src="{{ $product->image_url ?? 'https://placehold.co/220x220/1c1815/c9a86a?text=Salon+Care' }}" alt="{{ $product->name }}">
                        </div>
                        <div class="display-mid" style="font-size: 1.15rem;">{{ $product->name }}</div>
                        <div class="d-flex justify-content-between align-items-baseline border-top mt-3 pt-3" style="border-color: var(--hairline) !important;">
                            <span style="font-size: 0.62rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--bone-faint);">Professional</span>
                            <span style="font-family: var(--serif); font-size: 1.2rem; color: var(--gold);">₹{{ number_format($product->selling_price, 0) }}</span>
                        </div>
                    </div>
                </div>
            @empty
                @php
                    $fallbackProducts = [
                        ['Ionic Hot Air Styler','₹3,499','https://images.unsplash.com/photo-1522338242992-e1a54906a8da?auto=format&fit=crop&w=400&q=80'],
                        ['Keratin Repair Shampoo','₹1,250','https://images.unsplash.com/photo-1608248597279-f99d160bfcbc?auto=format&fit=crop&w=400&q=80'],
                        ['Botanical Volume Conditioner','₹1,390','https://images.unsplash.com/photo-1571781926291-c477ebfd024b?auto=format&fit=crop&w=400&q=80'],
                        ['Bridal Styling Kit','₹4,999','https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=400&q=80'],
                    ];
                @endphp
                @foreach($fallbackProducts as $p)
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="product-tile">
                            <div class="product-img-wrap">
                                <img src="{{ $p[2] }}" alt="{{ $p[0] }}">
                            </div>
                            <div class="display-mid" style="font-size: 1.15rem;">{{ $p[0] }}</div>
                            <div class="d-flex justify-content-between align-items-baseline border-top mt-3 pt-3" style="border-color: var(--hairline) !important;">
                                <span style="font-size: 0.62rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--bone-faint);">Professional</span>
                                <span style="font-family: var(--serif); font-size: 1.2rem; color: var(--gold);">{{ $p[1] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>
</section>

{{-- ============================================================
     WHY US
============================================================ --}}
<section class="why-band py-5 px-4 px-md-5" id="why-us" style="padding-top: clamp(4rem, 10vh, 8rem) !important; padding-bottom: clamp(4rem, 10vh, 8rem) !important;">
    <div class="mx-auto position-relative" style="max-width: 1500px; z-index: 2;">
        <div class="row g-4 mb-5 align-items-end">
            <div class="col-12 col-lg-8 reveal">
                <div class="eyebrow gold mb-3">Why choose us</div>
                <h2 class="display-large">
                    Not just a salon.<br>
                    <em>A ritual.</em>
                </h2>
            </div>
            <div class="col-12 col-lg-4 reveal">
                <p class="lead mb-0" style="max-width: 400px;">
                    Powered by {{ $company->name ?? 'SalonPro' }}'s smart scheduling and client care records, every visit is tailored to your hair profile, preferred stylist, and loyalty rewards.
                </p>
            </div>
        </div>

        @php
            $reasons = [
                ['01','Certified senior stylists','Trained in precision cutting, balayage, and modern bridal artistry.'],
                ['02','Zero waiting time','Real-time slot locking across branches with instant SMS and email confirmations.'],
                ['03','Personalized history','Formula notes saved securely so your look stays consistent every visit.'],
                ['04','Dermatologist tested','Sulfate-free professional care products for lasting shine and scalp health.'],
            ];
        @endphp

        <div class="row g-0 reveal-stagger border-top" style="border-color: var(--hairline) !important;">
            @foreach($reasons as $r)
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="why-item h-100">
                        <div class="why-item-num">{{ $r[0] }}</div>
                        <div class="display-mid mb-2" style="font-size: 1.3rem;">{{ $r[1] }}</div>
                        <p class="lead mb-0" style="font-size: 0.82rem; line-height: 1.65;">{{ $r[2] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     TEAM
============================================================ --}}
<section class="py-5 px-4 px-md-5" id="team" style="padding-top: clamp(4rem, 10vh, 8rem) !important; padding-bottom: clamp(4rem, 10vh, 8rem) !important;">
    <div class="mx-auto" style="max-width: 1500px;">
        <div class="row g-4 mb-5 align-items-end">
            <div class="col-12 col-lg-8 reveal">
                <div class="eyebrow mb-3">The artists</div>
                <h2 class="display-large">
                    Behind every<br><em>transformation</em>.
                </h2>
            </div>
            <div class="col-12 col-lg-4 reveal">
                <p class="lead mb-0" style="max-width: 400px;">
                    Creative specialists across our salon branches — each a master of their craft, each with a signature style.
                </p>
            </div>
        </div>

        <div class="row g-4 reveal-stagger">
            @forelse($employees ?? [] as $stylist)
                <div class="col-6 col-lg-3">
                    <div class="team-card">
                        <img src="{{ $stylist->avatar_url ?? 'https://images.unsplash.com/photo-1580618672591-eb180b1a973f?auto=format&fit=crop&w=600&q=80' }}" alt="{{ $stylist->name }}">
                        <div class="team-info">
                            <div class="display-mid mb-1" style="font-size: 1.4rem;">{{ $stylist->name }}</div>
                            <div style="font-size: 0.68rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--gold);">
                                {{ $stylist->designation ?? 'Senior Hairdresser' }}
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                @php
                    $fallbackTeam = [
                        ['Olivia Smith','Creative Hair Director','https://images.unsplash.com/photo-1595959183082-7b570b7e08e2?auto=format&fit=crop&w=600&q=80'],
                        ['Amelia Brown','Color & Keratin Specialist','https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=600&q=80'],
                        ['Emily Walker','Bridal & Skin Aesthetician','https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=600&q=80'],
                        ['Sophia Lee','Precision Cutting Specialist','https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=600&q=80'],
                    ];
                @endphp
                @foreach($fallbackTeam as $s)
                    <div class="col-6 col-lg-3">
                        <div class="team-card">
                            <img src="{{ $s[2] }}" alt="{{ $s[0] }}">
                            <div class="team-info">
                                <div class="display-mid mb-1" style="font-size: 1.4rem;">{{ $s[0] }}</div>
                                <div style="font-size: 0.68rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--gold);">{{ $s[1] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>
</section>

{{-- ============================================================
     FOOTER
============================================================ --}}
<footer class="footer pt-5 pb-4 px-4 px-md-5">
    <div class="mx-auto" style="max-width: 1500px;">
        <div class="row g-5 pb-4 border-bottom" style="border-color: var(--hairline) !important;">
            <div class="col-12 col-lg-4">
                <div class="footer-brand mb-3">{{ strtoupper($company->name ?? 'SALONPRO') }}</div>
                <p class="lead mb-0" style="max-width: 340px;">
                    A modern salon experience powered by smart scheduling, personalized care, and products that deliver.
                </p>
            </div>

            <div class="col-6 col-lg-2 footer-col">
                <h6>Contact</h6>
                <p class="mb-2">{{ $salon->phone ?? '+91 98765 43210' }}</p>
                <p class="mb-2">{{ $salon->email ?? 'hello@salonpro.app' }}</p>
                <p class="mb-0">{{ $salon->address ?? '120 Studio Avenue, Central District' }}</p>
            </div>

            <div class="col-6 col-lg-2 footer-col">
                <h6>Explore</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    <li><a href="#services">Services</a></li>
                    <li><a href="#booking">Booking</a></li>
                    <li><a href="#products">Products</a></li>
                    <li><a href="#team">Our Team</a></li>
                    <li><a href="#why-us">Why Us</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2 footer-col">
                <h6>Connect</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    <li><a href="#">Instagram</a></li>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">WhatsApp</a></li>
                    <li><a href="#">YouTube</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2 footer-col">
                <h6>Portal</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    <li><a href="{{ route('login') }}">Staff Login</a></li>
                    <li><a href="{{ route('register') }}">Register Salon</a></li>
                </ul>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center pt-4 gap-2" style="font-size: 0.72rem; color: var(--bone-faint);">
            <span>© {{ date('Y') }} {{ $company->name ?? 'SalonPro' }} — Crafted with care.</span>
            <span>Powered by SalonPro SaaS</span>
        </div>
    </div>
</footer>

@endsection

@push('scripts')
{{-- Lenis smooth scroll --}}
<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js"></script>

<script>
    $(function () {
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        /* ============================================
           PRELOADER — fade out on load
        ============================================ */
        $(window).on('load', function () {
            setTimeout(() => {
                $('#preloader').addClass('loaded');
                setTimeout(() => $('#preloader').remove(), 900);
            }, 400);
        });
        // Fallback if load event already fired
        if (document.readyState === 'complete') {
            setTimeout(() => $('#preloader').addClass('loaded'), 400);
            setTimeout(() => $('#preloader').remove(), 1300);
        }

        /* ============================================
           LENIS SMOOTH SCROLL
        ============================================ */
        let lenis = null;
        if (typeof Lenis !== 'undefined') {
            lenis = new Lenis({
                duration: 1.2,
                easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                smoothWheel: true,
            });
            function raf(time) {
                lenis.raf(time);
                requestAnimationFrame(raf);
            }
            requestAnimationFrame(raf);

            // Anchor links → Lenis scroll
            $('a[href^="#"]').on('click', function (e) {
                const id = $(this).attr('href');
                if (id && id !== '#') {
                    const $target = $(id);
                    if ($target.length) {
                        e.preventDefault();
                        lenis.scrollTo($target[0], { offset: -40, duration: 1.6 });
                    }
                }
            });
        }

        /* ============================================
           CUSTOM CURSOR
        ============================================ */
        const $dot = $('#cursorDot');
        const $ring = $('#cursorRing');
        let mouseX = 0, mouseY = 0;
        let dotX = 0, dotY = 0;
        let ringX = 0, ringY = 0;

        if (window.matchMedia('(hover: hover)').matches) {
            $(document).on('mousemove', function (e) {
                mouseX = e.clientX;
                mouseY = e.clientY;
            });

            function animateCursor() {
                dotX += (mouseX - dotX) * 0.55;
                dotY += (mouseY - dotY) * 0.55;
                ringX += (mouseX - ringX) * 0.18;
                ringY += (mouseY - ringY) * 0.18;
                $dot.css('transform', `translate(${dotX}px, ${dotY}px) translate(-50%, -50%)`);
                $ring.css('transform', `translate(${ringX}px, ${ringY}px) translate(-50%, -50%)`);
                requestAnimationFrame(animateCursor);
            }
            animateCursor();

            // Grow on hover
            $(document).on('mouseenter', 'a, button, .cursor-grow', () => $ring.addClass('grow'));
            $(document).on('mouseleave', 'a, button, .cursor-grow', () => $ring.removeClass('grow'));
        } else {
            $('body').addClass('no-cursor-reveal');
        }

        /* ============================================
           NAV — hide on scroll down
        ============================================ */
        let lastScroll = 0;
        const $nav = $('#siteNav');
        $(window).on('scroll', function () {
            const curr = $(this).scrollTop();
            if (curr > lastScroll && curr > 120) $nav.addClass('hidden');
            else $nav.removeClass('hidden');
            lastScroll = curr;
        });

        /* ============================================
           HERO PARALLAX
        ============================================ */
        const $heroBg = $('#heroBg');
        $(window).on('scroll', function () {
            const scrolled = $(this).scrollTop();
            if (scrolled < window.innerHeight) {
                $heroBg.css('transform', `translateY(${scrolled * 0.25}px) scale(1.05)`);
            }
        });

        /* ============================================
           CALENDAR
        ============================================ */
        let currentDate = new Date();
        let selectedDateStr = $('#selectedDateInput').val();

        function renderCalendar(dateObj) {
            const year = dateObj.getFullYear();
            const month = dateObj.getMonth();
            const monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];
            $('#calendarMonthLabel').text(`${monthNames[month]} ${year}`);

            const firstDay = new Date(year, month, 1).getDay();
            const startOffset = firstDay === 0 ? 6 : firstDay - 1;
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const today = new Date(); today.setHours(0, 0, 0, 0);

            let html = '';
            for (let i = 0; i < startOffset; i++) html += `<div></div>`;
            for (let day = 1; day <= daysInMonth; day++) {
                const cellDate = new Date(year, month, day);
                const iso = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const isPast = cellDate < today;
                const isActive = iso === selectedDateStr;
                html += `<div class="calendar-date ${isPast ? 'disabled' : ''} ${isActive ? 'active' : ''}" data-date="${iso}">${day}</div>`;
            }
            $('#calendarDaysContainer').html(html);
        }

        renderCalendar(currentDate);
        $('#prevMonthBtn').on('click', () => { currentDate.setMonth(currentDate.getMonth() - 1); renderCalendar(currentDate); });
        $('#nextMonthBtn').on('click', () => { currentDate.setMonth(currentDate.getMonth() + 1); renderCalendar(currentDate); });

        $(document).on('click', '.calendar-date:not(.disabled)', function () {
            $('.calendar-date').removeClass('active');
            $(this).addClass('active');
            selectedDateStr = $(this).data('date');
            $('#selectedDateInput').val(selectedDateStr);
            fetchAvailableSlots();
        });

        /* ============================================
           SERVICE CARD → preselect + scroll
        ============================================ */
        $('.select-service-card').on('click', function () {
            const serviceId = $(this).data('service-id');
            if (serviceId) $('#serviceSelect').val(serviceId).trigger('change');
            // Smooth scroll to booking
            if (lenis) lenis.scrollTo('#booking', { offset: -40, duration: 1.6 });
            else document.getElementById('booking').scrollIntoView({ behavior: 'smooth' });
        });

        /* ============================================
           FETCH AVAILABLE SLOTS
        ============================================ */
        function fetchAvailableSlots() {
            const salonId = $('#salonSelect').val();
            const serviceId = $('#serviceSelect').val();
            const employeeId = $('#employeeSelect').val();
            const date = $('#selectedDateInput').val();
            if (!salonId || !serviceId || !date) return;

            $.get("{{ url('/api/public/available-slots') }}", {
                salon_id: salonId, service_id: serviceId, employee_id: employeeId, date: date
            }).done(function (response) {
                if (Array.isArray(response.slots)) {
                    let options = '<option value="">Select Time Slot</option>';
                    response.slots.forEach(slot => {
                        options += `<option value="${slot.value}">${slot.label}</option>`;
                    });
                    $('#timeSlotSelect').html(options);
                }
            });
        }
        $('#salonSelect, #serviceSelect, #employeeSelect').on('change', fetchAvailableSlots);

        /* ============================================
           SUBMIT BOOKING
        ============================================ */
        $('#publicBookingForm').on('submit', function (e) {
            e.preventDefault();
            const $btn = $('#submitBookingBtn');
            const $alert = $('#bookingAlert');

            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Booking...');
            $alert.addClass('d-none').removeClass('alert-success alert-danger');

            $.post("{{ url('/appointments/book') }}", $(this).serialize())
                .done(res => {
                    $alert.removeClass('d-none').addClass('alert-success')
                          .text(res.message || 'Appointment booked! Check your email for confirmation.');
                    $('#publicBookingForm')[0].reset();
                    $('#selectedDateInput').val(selectedDateStr);
                })
                .fail(xhr => {
                    const msg = xhr.responseJSON?.message || 'Selected slot is no longer available. Please pick another time.';
                    $alert.removeClass('d-none').addClass('alert-danger').text(msg);
                })
                .always(() => $btn.prop('disabled', false).html('Book Appointment <i class="bi bi-arrow-right"></i>'));
        });

        /* ============================================
           SCROLL REVEAL
        ============================================ */
        const revealEls = document.querySelectorAll('.reveal, .reveal-stagger');
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        if (entry.target.classList.contains('reveal-stagger')) {
                            Array.from(entry.target.children).forEach((child, i) => {
                                child.style.transitionDelay = `${i * 80}ms`;
                            });
                        }
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });
            revealEls.forEach(el => io.observe(el));
        } else {
            revealEls.forEach(el => el.classList.add('visible'));
        }

        /* ============================================
           COUNT-UP STATS
        ============================================ */
        const statEls = document.querySelectorAll('[data-count]');
        const statsIO = 'IntersectionObserver' in window ? new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.dataset.count || '0', 10);
                const dur = 1600;
                const start = performance.now();
                function tick(now) {
                    const p = Math.min((now - start) / dur, 1);
                    el.textContent = Math.floor(target * (1 - Math.pow(1 - p, 3))).toLocaleString();
                    if (p < 1) requestAnimationFrame(tick);
                    else el.textContent = target.toLocaleString();
                }
                requestAnimationFrame(tick);
                statsIO.unobserve(el);
            });
        }, { threshold: 0.5 }) : null;
        statEls.forEach(el => statsIO ? statsIO.observe(el) : (el.textContent = el.dataset.count));
    });
</script>
@endpush