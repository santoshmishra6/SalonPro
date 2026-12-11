@extends('layouts.auth')

@section('title', 'Dashboard — SalonPro')

@push('styles')
<style>
    /* ============================================================
       DASHBOARD — Editorial Admin
    ============================================================ */
    :root {
        --db-bg: #f6f2ef;
        --db-surface: #ffffff;
        --db-muted: #ece5e0;
        --db-ink: #221f1e;
        --db-ink-muted: #6e6560;
        --db-ink-faint: #b5aca6;
        --db-border: #e3dbd5;
        --db-crimson: #9e2a24;
        --db-crimson-hover: #83211c;
        --db-gold: #c9a86a;
        --db-gold-bright: #e0c28a;
        --db-green: #1e7e4f;
        --db-green-bg: #f2faf5;
        --db-amber: #b7791f;
        --db-amber-bg: #fdf6e3;
        --db-red: #dc3545;
        --db-red-bg: #fef5f4;
        --db-blue: #2563eb;
        --db-blue-bg: #eff6ff;

        --db-shadow-sm: 0 1px 3px rgba(34, 31, 30, 0.05);
        --db-shadow-md: 0 4px 16px rgba(34, 31, 30, 0.06);
        --db-shadow-lg: 0 12px 32px rgba(34, 31, 30, 0.08);

        --db-ease: cubic-bezier(0.16, 1, 0.3, 1);
    }

    body {
        background: var(--db-bg);
        color: var(--db-ink);
        overflow-x: hidden;
    }

    /* ============================================================
       LAYOUT SHELL
    ============================================================ */
    .db-shell {
        display: grid;
        grid-template-columns: 1fr;
        min-height: 100vh;
    }
    @media (min-width: 992px) {
        .db-shell { grid-template-columns: 260px 1fr; }
    }

    /* ============================================================
       SIDEBAR
    ============================================================ */
    .db-sidebar {
        background: #1d1917;
        color: #fff;
        display: none;
        flex-direction: column;
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
        padding: 1.75rem 0;
    }
    @media (min-width: 992px) {
        .db-sidebar { display: flex; }
    }

    .db-sidebar::-webkit-scrollbar { width: 6px; }
    .db-sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 3px; }

    .db-brand {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.5rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        color: #fff;
        text-decoration: none;
        padding: 0 1.5rem 1.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        border-bottom: 1px solid rgba(255,255,255,0.08);
        margin-bottom: 1.5rem;
    }
    .db-brand:hover { color: var(--db-gold); }
    .db-brand::before {
        content: '';
        width: 8px; height: 8px;
        border-radius: 50%;
        background: var(--db-gold);
    }

    .db-nav {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
        padding: 0 0.75rem;
        flex: 1;
    }
    .db-nav-section {
        font-size: 0.6rem;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        color: rgba(255,255,255,0.35);
        padding: 1.25rem 0.75rem 0.6rem;
        font-weight: 600;
    }
    .db-nav-link {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.65rem 0.85rem;
        border-radius: 8px;
        color: rgba(255,255,255,0.7);
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.2s var(--db-ease);
    }
    .db-nav-link i {
        font-size: 0.95rem;
        width: 20px;
        text-align: center;
        flex-shrink: 0;
    }
    .db-nav-link:hover {
        background: rgba(255,255,255,0.06);
        color: #fff;
    }
    .db-nav-link.active {
        background: var(--db-crimson);
        color: #fff;
    }
    .db-nav-link.active i { color: #fff; }
    .db-nav-link .badge-count {
        margin-left: auto;
        font-size: 0.65rem;
        font-weight: 700;
        background: rgba(255,255,255,0.15);
        padding: 0.15rem 0.5rem;
        border-radius: 999px;
        color: #fff;
    }
    .db-nav-link.active .badge-count {
        background: rgba(255,255,255,0.25);
    }

    /* Sidebar user card */
    .db-sidebar-footer {
        padding: 1rem 0.75rem 0;
        margin-top: auto;
        border-top: 1px solid rgba(255,255,255,0.08);
    }
    .db-user-card {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem;
        border-radius: 10px;
        transition: background 0.2s ease;
        cursor: pointer;
    }
    .db-user-card:hover { background: rgba(255,255,255,0.06); }
    .db-user-avatar {
        width: 36px; height: 36px;
        border-radius: 50%;
        background: var(--db-gold);
        color: var(--db-ink);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .db-user-info { flex: 1; min-width: 0; }
    .db-user-name {
        font-size: 0.82rem;
        font-weight: 600;
        color: #fff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .db-user-role {
        font-size: 0.68rem;
        color: rgba(255,255,255,0.45);
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    /* ============================================================
       MAIN AREA
    ============================================================ */
    .db-main {
        min-width: 0;
        padding: 1.5rem 1rem;
    }
    @media (min-width: 768px) {
        .db-main { padding: 2rem 2rem; }
    }
    @media (min-width: 1200px) {
        .db-main { padding: 2.5rem 3rem; }
    }

    /* ============================================================
       TOP BAR
    ============================================================ */
    .db-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 2rem;
    }
    .db-page-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(1.6rem, 3vw, 2.2rem);
        font-weight: 600;
        line-height: 1.1;
        letter-spacing: -0.01em;
        color: var(--db-ink);
        margin: 0;
    }
    .db-page-title em { font-style: italic; color: var(--db-crimson); }
    .db-page-sub {
        font-size: 0.85rem;
        color: var(--db-ink-muted);
        margin: 0.35rem 0 0;
    }

    .db-topbar-actions {
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

    .db-search {
        position: relative;
        width: 240px;
        max-width: 100%;
    }
    .db-search input {
        width: 100%;
        background: var(--db-surface);
        border: 1px solid var(--db-border);
        border-radius: 999px;
        padding: 0.5rem 1rem 0.5rem 2.25rem;
        font-size: 0.82rem;
        color: var(--db-ink);
        transition: all 0.2s ease;
    }
    .db-search input:focus {
        outline: none;
        border-color: var(--db-crimson);
        box-shadow: 0 0 0 3px rgba(158, 42, 36, 0.1);
    }
    .db-search i {
        position: absolute;
        left: 0.85rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--db-ink-faint);
        font-size: 0.8rem;
    }

    .db-icon-btn {
        position: relative;
        width: 38px; height: 38px;
        border-radius: 50%;
        background: var(--db-surface);
        border: 1px solid var(--db-border);
        color: var(--db-ink);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .db-icon-btn:hover {
        border-color: var(--db-crimson);
        color: var(--db-crimson);
    }
    .db-icon-btn .dot {
        position: absolute;
        top: 6px; right: 6px;
        width: 8px; height: 8px;
        border-radius: 50%;
        background: var(--db-crimson);
        border: 2px solid var(--db-surface);
    }

    .db-avatar-btn {
        width: 38px; height: 38px;
        border-radius: 50%;
        background: var(--db-gold);
        color: var(--db-ink);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-family: 'Cormorant Garamond', serif;
        font-weight: 700;
        font-size: 1rem;
        border: none;
        cursor: pointer;
        transition: transform 0.2s ease;
        text-decoration: none;
    }
    .db-avatar-btn:hover { transform: scale(1.05); color: var(--db-ink); }

    /* ============================================================
       BUTTONS
    ============================================================ */
    .db-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.2rem;
        font-size: 0.78rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        font-weight: 600;
        border-radius: 999px;
        border: none;
        cursor: pointer;
        transition: all 0.2s var(--db-ease);
        text-decoration: none;
    }
    .db-btn-primary {
        background: var(--db-crimson);
        color: #fff;
        box-shadow: 0 4px 12px rgba(158, 42, 36, 0.25);
    }
    .db-btn-primary:hover {
        background: var(--db-crimson-hover);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(158, 42, 36, 0.3);
    }
    .db-btn-ghost {
        background: transparent;
        color: var(--db-ink);
        border: 1px solid var(--db-border);
    }
    .db-btn-ghost:hover {
        background: var(--db-surface);
        border-color: var(--db-ink-muted);
        color: var(--db-ink);
    }

    /* ============================================================
       ONBOARDING BANNER
    ============================================================ */
    .db-onboarding {
        background: linear-gradient(135deg, #1d1917 0%, #2a2320 100%);
        color: #fff;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    .db-onboarding::before {
        content: '';
        position: absolute;
        top: -100px; right: -100px;
        width: 300px; height: 300px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(201,168,106,0.2), transparent 70%);
        pointer-events: none;
    }
    .db-onboarding > * { position: relative; z-index: 2; }
    .db-onboarding-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.35rem;
        font-weight: 600;
        margin-bottom: 0.4rem;
    }
    .db-onboarding-sub {
        font-size: 0.82rem;
        color: rgba(255,255,255,0.65);
        margin-bottom: 1.25rem;
    }
    .db-onboarding-steps {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.6rem;
    }
    .db-onboarding-step {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.7rem 0.85rem;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 10px;
        font-size: 0.82rem;
        color: #fff;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .db-onboarding-step:hover {
        background: rgba(255,255,255,0.12);
        border-color: rgba(201,168,106,0.4);
        color: #fff;
    }
    .db-onboarding-step.done {
        opacity: 0.55;
        text-decoration: line-through;
    }
    .db-onboarding-step i {
        width: 22px; height: 22px;
        border-radius: 50%;
        background: rgba(201,168,106,0.2);
        border: 1px solid rgba(201,168,106,0.4);
        color: var(--db-gold);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        flex-shrink: 0;
    }
    .db-onboarding-step.done i {
        background: var(--db-green);
        border-color: var(--db-green);
        color: #fff;
    }

    /* ============================================================
       KPI CARDS
    ============================================================ */
    .db-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }
    .db-kpi {
        background: var(--db-surface);
        border: 1px solid var(--db-border);
        border-radius: 14px;
        padding: 1.25rem;
        position: relative;
        overflow: hidden;
        transition: all 0.3s var(--db-ease);
    }
    .db-kpi:hover {
        border-color: var(--db-gold);
        transform: translateY(-2px);
        box-shadow: var(--db-shadow-md);
    }
    .db-kpi-label {
        font-size: 0.62rem;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: var(--db-ink-muted);
        font-weight: 600;
        margin-bottom: 0.6rem;
    }
    .db-kpi-value {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2rem;
        font-weight: 700;
        line-height: 1;
        color: var(--db-ink);
        margin-bottom: 0.5rem;
    }
    .db-kpi-trend {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.25rem 0.55rem;
        border-radius: 999px;
    }
    .db-kpi-trend.up {
        background: var(--db-green-bg);
        color: var(--db-green);
    }
    .db-kpi-trend.down {
        background: var(--db-red-bg);
        color: var(--db-red);
    }
    .db-kpi-trend.flat {
        background: var(--db-muted);
        color: var(--db-ink-muted);
    }
    .db-kpi-icon {
        position: absolute;
        top: 1rem; right: 1rem;
        width: 40px; height: 40px;
        border-radius: 10px;
        background: var(--db-muted);
        color: var(--db-crimson);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    /* ============================================================
       CARD PANEL
    ============================================================ */
    .db-card {
        background: var(--db-surface);
        border: 1px solid var(--db-border);
        border-radius: 14px;
        margin-bottom: 1.5rem;
        overflow: hidden;
    }
    .db-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.1rem 1.25rem;
        border-bottom: 1px solid var(--db-border);
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .db-card-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.15rem;
        font-weight: 600;
        color: var(--db-ink);
        margin: 0;
        letter-spacing: -0.005em;
    }
    .db-card-sub {
        font-size: 0.72rem;
        color: var(--db-ink-muted);
        margin: 0.15rem 0 0;
    }
    .db-card-body { padding: 1.25rem; }

    /* ============================================================
       APPOINTMENTS LIST
    ============================================================ */
    .db-appt-list { display: flex; flex-direction: column; }
    .db-appt {
        display: grid;
        grid-template-columns: 60px 1fr auto;
        gap: 1rem;
        align-items: center;
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid var(--db-border);
        transition: background 0.15s ease;
    }
    .db-appt:last-child { border-bottom: none; }
    .db-appt:hover { background: #faf8f6; }
    .db-appt-time {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.05rem;
        font-weight: 600;
        color: var(--db-ink);
        line-height: 1;
    }
    .db-appt-time small {
        display: block;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.65rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--db-ink-muted);
        font-weight: 500;
        margin-top: 0.2rem;
    }
    .db-appt-name {
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--db-ink);
        margin: 0;
        line-height: 1.2;
    }
    .db-appt-meta {
        font-size: 0.75rem;
        color: var(--db-ink-muted);
        margin: 0.15rem 0 0;
    }
    .db-appt-status {
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        padding: 0.3rem 0.7rem;
        border-radius: 999px;
    }
    .db-appt-status.confirmed {
        background: var(--db-green-bg);
        color: var(--db-green);
    }
    .db-appt-status.pending {
        background: var(--db-amber-bg);
        color: var(--db-amber);
    }
    .db-appt-status.completed {
        background: var(--db-blue-bg);
        color: var(--db-blue);
    }
    .db-appt-status.cancelled {
        background: var(--db-red-bg);
        color: var(--db-red);
    }

    /* ============================================================
       CHART (pure SVG)
    ============================================================ */
    .db-chart {
        height: 220px;
        display: flex;
        align-items: flex-end;
        gap: 8px;
        padding: 0.5rem 0;
    }
    .db-chart-bar {
        flex: 1;
        background: linear-gradient(180deg, var(--db-crimson) 0%, var(--db-crimson-hover) 100%);
        border-radius: 6px 6px 0 0;
        position: relative;
        min-height: 8px;
        transition: all 0.4s var(--db-ease);
        cursor: pointer;
    }
    .db-chart-bar:hover {
        background: linear-gradient(180deg, var(--db-gold) 0%, var(--db-crimson) 100%);
    }
    .db-chart-bar::after {
        content: attr(data-value);
        position: absolute;
        top: -22px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--db-ink);
        opacity: 0;
        transition: opacity 0.2s ease;
        white-space: nowrap;
    }
    .db-chart-bar:hover::after { opacity: 1; }
    .db-chart-labels {
        display: flex;
        gap: 8px;
        margin-top: 0.6rem;
    }
    .db-chart-label {
        flex: 1;
        text-align: center;
        font-size: 0.68rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--db-ink-muted);
        font-weight: 500;
    }

    /* ============================================================
       STYLIST LEADERBOARD
    ============================================================ */
    .db-stylist {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        padding: 0.8rem 0;
        border-bottom: 1px solid var(--db-border);
    }
    .db-stylist:last-child { border-bottom: none; }
    .db-stylist-avatar {
        width: 42px; height: 42px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
        border: 2px solid var(--db-surface);
        box-shadow: var(--db-shadow-sm);
    }
    .db-stylist-info { flex: 1; min-width: 0; }
    .db-stylist-name {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--db-ink);
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .db-stylist-meta {
        font-size: 0.7rem;
        color: var(--db-ink-muted);
    }
    .db-stylist-value {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--db-crimson);
        text-align: right;
    }
    .db-stylist-value small {
        display: block;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.62rem;
        color: var(--db-ink-muted);
        letter-spacing: 0.1em;
        text-transform: uppercase;
        font-weight: 500;
        margin-top: 0.1rem;
    }

    /* ============================================================
       ACTIVITY TIMELINE
    ============================================================ */
    .db-activity {
        display: flex;
        gap: 0.85rem;
        padding: 0.7rem 0;
        border-bottom: 1px solid var(--db-border);
    }
    .db-activity:last-child { border-bottom: none; }
    .db-activity-icon {
        width: 32px; height: 32px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        flex-shrink: 0;
    }
    .db-activity-icon.green { background: var(--db-green-bg); color: var(--db-green); }
    .db-activity-icon.amber { background: var(--db-amber-bg); color: var(--db-amber); }
    .db-activity-icon.blue { background: var(--db-blue-bg); color: var(--db-blue); }
    .db-activity-icon.gray { background: var(--db-muted); color: var(--db-ink-muted); }
    .db-activity-text {
        font-size: 0.82rem;
        color: var(--db-ink);
        line-height: 1.45;
        margin: 0;
    }
    .db-activity-text strong { font-weight: 600; }
    .db-activity-time {
        font-size: 0.68rem;
        color: var(--db-ink-faint);
        letter-spacing: 0.04em;
    }

    /* ============================================================
       QUICK ACTIONS
    ============================================================ */
    .db-quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 0.7rem;
    }
    .db-quick-action {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        padding: 1.1rem 0.75rem;
        background: var(--db-bg);
        border: 1px solid var(--db-border);
        border-radius: 12px;
        text-decoration: none;
        color: var(--db-ink);
        font-size: 0.78rem;
        font-weight: 600;
        text-align: center;
        transition: all 0.25s var(--db-ease);
    }
    .db-quick-action:hover {
        background: var(--db-surface);
        border-color: var(--db-crimson);
        color: var(--db-crimson);
        transform: translateY(-2px);
        box-shadow: var(--db-shadow-sm);
    }
    .db-quick-action i {
        font-size: 1.25rem;
        color: var(--db-crimson);
        transition: transform 0.25s ease;
    }
    .db-quick-action:hover i { transform: scale(1.1); }

    /* ============================================================
       PUBLIC LINK BANNER
    ============================================================ */
    .db-public-link {
        background: linear-gradient(135deg, #fdf6e3 0%, #f9ecc9 100%);
        border: 1px solid rgba(183, 121, 31, 0.2);
        border-radius: 14px;
        padding: 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .db-public-link-icon {
        width: 44px; height: 44px;
        border-radius: 10px;
        background: #fff;
        color: var(--db-amber);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .db-public-link-body { flex: 1; min-width: 200px; }
    .db-public-link-title {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--db-ink);
        margin: 0;
    }
    .db-public-link-url {
        font-size: 0.78rem;
        color: var(--db-amber);
        font-family: 'Courier New', monospace;
        margin-top: 0.15rem;
        word-break: break-all;
    }

    @media (max-width: 767px) {
        .db-appt {
            grid-template-columns: 50px 1fr;
            padding: 0.85rem 1rem;
        }
        .db-appt-status {
            grid-column: 2;
            justify-self: start;
        }
        .db-kpi-value { font-size: 1.6rem; }
    }
</style>
@endpush

@section('content')
<div class="db-shell">

    {{-- ==========================================================
         SIDEBAR
    ========================================================== --}}
    <aside class="db-sidebar">
        <a href="{{ url('/') }}" class="db-brand">
            SALONPRO
        </a>

        <nav class="db-nav">
            <div class="db-nav-section">Overview</div>
            <a href="{{ route('owner.dashboard') }}" class="db-nav-link active">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>
            <a href="#" class="db-nav-link">
                <i class="bi bi-calendar2-week"></i>
                <span>Appointments</span>
                <span class="badge-count">8</span>
            </a>
            <a href="#" class="db-nav-link">
                <i class="bi bi-people"></i>
                <span>Customers</span>
            </a>

            <div class="db-nav-section">Manage</div>
            <a href="#" class="db-nav-link">
                <i class="bi bi-scissors"></i>
                <span>Services</span>
            </a>
            <a href="#" class="db-nav-link">
                <i class="bi bi-person-badge"></i>
                <span>Stylists</span>
            </a>
            <a href="#" class="db-nav-link">
                <i class="bi bi-box-seam"></i>
                <span>Products</span>
            </a>
            <a href="#" class="db-nav-link">
                <i class="bi bi-bar-chart-line"></i>
                <span>Reports</span>
            </a>

            <div class="db-nav-section">Account</div>
            <a href="#" class="db-nav-link">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
            <a href="#" class="db-nav-link">
                <i class="bi bi-globe"></i>
                <span>Public Page</span>
                <i class="bi bi-box-arrow-up-right" style="font-size: 0.7rem; margin-left: auto; opacity: 0.6;"></i>
            </a>
        </nav>

        <div class="db-sidebar-footer">
            <div class="db-user-card">
                <div class="db-user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}
                </div>
                <div class="db-user-info">
                    <div class="db-user-name">{{ auth()->user()->name ?? 'Salon Owner' }}</div>
                    <div class="db-user-role">{{ auth()->user()->role ?? 'Owner' }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-link p-0" title="Logout" style="color: rgba(255,255,255,0.5);">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ==========================================================
         MAIN CONTENT
    ========================================================== --}}
    <main class="db-main">

        {{-- Top bar --}}
        <div class="db-topbar">
            <div>
                <h1 class="db-page-title">
                    Welcome back, <em>{{ auth()->user()->name ?? 'Owner' }}</em>.
                </h1>
                <p class="db-page-sub">
                    {{ now()->format('l, F j, Y') }} — Here's what's happening at your salon today.
                </p>
            </div>
            <div class="db-topbar-actions">
                <div class="db-search d-none d-md-block">
                    <i class="bi bi-search"></i>
                    <input type="text" placeholder="Search customers, bookings...">
                </div>
                <button class="db-icon-btn" title="Notifications">
                    <i class="bi bi-bell"></i>
                    <span class="dot"></span>
                </button>
                <a href="#" class="db-avatar-btn" title="Profile">
                    {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}
                </a>
            </div>
        </div>

        {{-- Public link banner --}}
        <div class="db-public-link mb-4">
            <div class="db-public-link-icon">
                <i class="bi bi-link-45deg"></i>
            </div>
            <div class="db-public-link-body">
                <p class="db-public-link-title">Your salon's public booking page</p>
                <p class="db-public-link-url">{{ url('/') }}/{{ auth()->user()->salon->slug ?? 'your-salon' }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="#" class="db-btn db-btn-ghost" style="font-size: 0.72rem; padding: 0.5rem 1rem;">
                    <i class="bi bi-files"></i> Copy
                </a>
                <a href="#" class="db-btn db-btn-primary" style="font-size: 0.72rem; padding: 0.5rem 1rem;">
                    <i class="bi bi-box-arrow-up-right"></i> Preview
                </a>
            </div>
        </div>

        {{-- Onboarding checklist --}}
        @if(isset($showOnboarding) && $showOnboarding)
        <div class="db-onboarding">
            <div class="db-onboarding-title">Get your salon ready in 4 steps</div>
            <p class="db-onboarding-sub">Complete your setup to start accepting online bookings.</p>
            <div class="db-onboarding-steps">
                <a href="#" class="db-onboarding-step">
                    <i class="bi bi-check2"></i>
                    <span>Add a service</span>
                </a>
                <a href="#" class="db-onboarding-step">
                    <i class="bi bi-check2"></i>
                    <span>Invite your team</span>
                </a>
                <a href="#" class="db-onboarding-step">
                    <i class="bi bi-check2"></i>
                    <span>Set working hours</span>
                </a>
                <a href="#" class="db-onboarding-step">
                    <i class="bi bi-check2"></i>
                    <span>Share your page</span>
                </a>
            </div>
        </div>
        @endif

        {{-- KPI cards --}}
        <div class="db-kpi-grid">
            <div class="db-kpi">
                <div class="db-kpi-icon"><i class="bi bi-calendar-check"></i></div>
                <div class="db-kpi-label">Today's Bookings</div>
                <div class="db-kpi-value">{{ $stats['today_bookings'] ?? '12' }}</div>
                <span class="db-kpi-trend up"><i class="bi bi-arrow-up-short"></i> 18% vs yesterday</span>
            </div>

            <div class="db-kpi">
                <div class="db-kpi-icon"><i class="bi bi-currency-rupee"></i></div>
                <div class="db-kpi-label">Today's Revenue</div>
                <div class="db-kpi-value">₹{{ $stats['today_revenue'] ?? '18,450' }}</div>
                <span class="db-kpi-trend up"><i class="bi bi-arrow-up-short"></i> 24% vs yesterday</span>
            </div>

            <div class="db-kpi">
                <div class="db-kpi-icon"><i class="bi bi-person-plus"></i></div>
                <div class="db-kpi-label">New Customers</div>
                <div class="db-kpi-value">{{ $stats['new_customers'] ?? '5' }}</div>
                <span class="db-kpi-trend flat">Same as yesterday</span>
            </div>

            <div class="db-kpi">
                <div class="db-kpi-icon"><i class="bi bi-speedometer2"></i></div>
                <div class="db-kpi-label">Occupancy</div>
                <div class="db-kpi-value">{{ $stats['occupancy'] ?? '78' }}<span style="font-size: 0.7em;">%</span></div>
                <span class="db-kpi-trend down"><i class="bi bi-arrow-down-short"></i> 4% vs yesterday</span>
            </div>
        </div>

        {{-- Two-column layout --}}
        <div class="row g-4">
            {{-- Left column (wider) --}}
            <div class="col-lg-8">

                {{-- Revenue chart --}}
                <div class="db-card">
                    <div class="db-card-head">
                        <div>
                            <h2 class="db-card-title">Revenue Overview</h2>
                            <p class="db-card-sub">Last 7 days · Total ₹1,42,850</p>
                        </div>
                        <select class="form-select form-select-sm" style="width: auto; font-size: 0.75rem; border-radius: 8px;">
                            <option>Last 7 days</option>
                            <option>Last 30 days</option>
                            <option>This year</option>
                        </select>
                    </div>
                    <div class="db-card-body">
                        <div class="db-chart">
                            @php
                                $chartData = [42, 58, 35, 72, 64, 88, 76];
                                $max = max($chartData);
                                $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                            @endphp
                            @foreach($chartData as $i => $value)
                                <div class="db-chart-bar"
                                     style="height: {{ ($value / $max) * 100 }}%;"
                                     data-value="₹{{ number_format($value * 200, 0) }}">
                                </div>
                            @endforeach
                        </div>
                        <div class="db-chart-labels">
                            @foreach($days as $day)
                                <div class="db-chart-label">{{ $day }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Today's appointments --}}
                <div class="db-card">
                    <div class="db-card-head">
                        <div>
                            <h2 class="db-card-title">Today's Appointments</h2>
                            <p class="db-card-sub">12 scheduled · 3 completed</p>
                        </div>
                        <a href="#" class="db-btn db-btn-ghost" style="font-size: 0.7rem; padding: 0.4rem 0.9rem;">
                            View all <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="db-appt-list">
                        @php
                            $appointments = [
                                ['09:00 AM', 'Priya Sharma', 'Haircut & Styling · with Olivia', 'completed', '45m'],
                                ['10:30 AM', 'Anjali Mehta', 'Hair Color · with Amelia', 'confirmed', '90m'],
                                ['12:00 PM', 'Rahul Kumar', 'Beard Trim · with Rohan', 'confirmed', '30m'],
                                ['01:30 PM', 'Sneha Patel', 'Bridal Makeup · with Emily', 'pending', '180m'],
                                ['03:00 PM', 'Kavya Reddy', 'Hair Spa · with Olivia', 'confirmed', '75m'],
                            ];
                        @endphp
                        @foreach($appointments as $appt)
                            <div class="db-appt">
                                <div class="db-appt-time">
                                    {{ explode(' ', $appt[0])[0] }}
                                    <small>{{ explode(' ', $appt[0])[1] }}</small>
                                </div>
                                <div>
                                    <p class="db-appt-name">{{ $appt[1] }}</p>
                                    <p class="db-appt-meta">{{ $appt[2] }}</p>
                                </div>
                                <span class="db-appt-status {{ $appt[3] }}">{{ $appt[3] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            {{-- Right column (narrower) --}}
            <div class="col-lg-4">

                {{-- Quick actions --}}
                <div class="db-card">
                    <div class="db-card-head">
                        <h2 class="db-card-title">Quick Actions</h2>
                    </div>
                    <div class="db-card-body">
                        <div class="db-quick-actions">
                            <a href="#" class="db-quick-action">
                                <i class="bi bi-plus-circle"></i>
                                <span>Add Service</span>
                            </a>
                            <a href="#" class="db-quick-action">
                                <i class="bi bi-person-plus"></i>
                                <span>Add Stylist</span>
                            </a>
                            <a href="#" class="db-quick-action">
                                <i class="bi bi-calendar-plus"></i>
                                <span>New Booking</span>
                            </a>
                            <a href="#" class="db-quick-action">
                                <i class="bi bi-gear"></i>
                                <span>Settings</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Top stylists --}}
                <div class="db-card">
                    <div class="db-card-head">
                        <h2 class="db-card-title">Top Stylists</h2>
                        <p class="db-card-sub">This week</p>
                    </div>
                    <div class="db-card-body">
                        @php
                            $stylists = [
                                ['Olivia Smith', '8 bookings', '₹4,200', 'https://images.unsplash.com/photo-1595959183082-7b570b7e08e2?auto=format&fit=crop&w=100&q=80'],
                                ['Amelia Brown', '6 bookings', '₹3,800', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=100&q=80'],
                                ['Emily Walker', '5 bookings', '₹2,950', 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=100&q=80'],
                            ];
                        @endphp
                        @foreach($stylists as $stylist)
                            <div class="db-stylist">
                                <img src="{{ $stylist[3] }}" alt="{{ $stylist[0] }}" class="db-stylist-avatar">
                                <div class="db-stylist-info">
                                    <p class="db-stylist-name">{{ $stylist[0] }}</p>
                                    <div class="db-stylist-meta">{{ $stylist[1] }}</div>
                                </div>
                                <div class="db-stylist-value">
                                    {{ $stylist[2] }}
                                    <small>This week</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Recent activity --}}
                <div class="db-card">
                    <div class="db-card-head">
                        <h2 class="db-card-title">Recent Activity</h2>
                    </div>
                    <div class="db-card-body">
                        @php
                            $activities = [
                                ['green', 'bi-check-circle', '<strong>Priya Sharma</strong> completed her haircut', '2 min ago'],
                                ['blue', 'bi-calendar-plus', '<strong>Anjali Mehta</strong> booked a hair color session', '18 min ago'],
                                ['amber', 'bi-clock', '<strong>Rahul Kumar</strong>\'s appointment is pending confirmation', '1 hr ago'],
                                ['gray', 'bi-person-plus', 'New customer <strong>Kavya Reddy</strong> registered', '2 hr ago'],
                            ];
                        @endphp
                        @foreach($activities as $activity)
                            <div class="db-activity">
                                <div class="db-activity-icon {{ $activity[0] }}">
                                    <i class="bi {{ $activity[1] }}"></i>
                                </div>
                                <div>
                                    <p class="db-activity-text">{!! $activity[2] !!}</p>
                                    <div class="db-activity-time">{{ $activity[3] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>

    </main>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        // Copy public link
        $('.db-public-link .db-btn-ghost').on('click', function (e) {
            e.preventDefault();
            const url = $('.db-public-link-url').text().trim();
            navigator.clipboard.writeText(url).then(function () {
                const $btn = $('.db-public-link .db-btn-ghost');
                const originalHtml = $btn.html();
                $btn.html('<i class="bi bi-check2"></i> Copied!');
                setTimeout(() => $btn.html(originalHtml), 1800);
            });
        });
    });
</script>
@endpush