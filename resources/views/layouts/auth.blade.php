<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign In') — SalonPro</title>

    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/salonpro-logo.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/salonpro-logo.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 + Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Base Custom Stylesheet -->
    <link href="{{ asset('css/custom.css') }}?v=2" rel="stylesheet">

    <!-- Tailwind CSS v4 Browser CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-display: "Cormorant Garamond", serif;
            --font-sans: "Plus Jakarta Sans", sans-serif;
            --color-sp-bg: #f6f2ef;
            --color-sp-surface: #ffffff;
            --color-sp-muted: #ece5e0;
            --color-sp-brown: #6e5041;
            --color-sp-brown-dark: #4f372b;
            --color-sp-crimson: #9e2a24;
            --color-sp-crimson-hover: #83211c;
            --color-sp-charcoal: #221f1e;
            --color-sp-ink-muted: #6e6560;
            --color-sp-border: #e3dbd5;
        }
    </style>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f6f2ef;
            color: #221f1e;
            min-height: 100vh;
        }

        .font-editorial {
            font-family: 'Cormorant Garamond', serif;
            letter-spacing: 0.04em;
        }

        .auth-form-card {
            background-color: #ffffff;
            border: 1px solid #e3dbd5;
            border-radius: 22px;
            box-shadow: 0 16px 36px rgba(34, 31, 30, 0.06);
        }

        .auth-form-card .form-control {
            background-color: #f6f2ef;
            border: 1px solid #e3dbd5;
            border-radius: 12px;
            padding: 0.68rem 0.95rem;
            font-size: 0.9rem;
            color: #221f1e;
        }

        .auth-form-card .form-control:focus {
            background-color: #ffffff;
            border-color: #9e2a24;
            box-shadow: 0 0 0 0.2rem rgba(158, 42, 36, 0.14);
        }

        .btn-crimson {
            background-color: #9e2a24;
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 0.72rem 1.5rem;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-crimson:hover {
            background-color: #83211c;
            color: #fff;
            transform: translateY(-1px);
        }

        .auth-visual-panel {
            background: radial-gradient(circle at 65% 35%, #8b6653 0%, #6e5041 52%, #4f372b 100%);
        }
    </style>
    @stack('styles')
</head>

<body>
    @yield('content')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/custom.js') }}"></script>
    @stack('scripts')
</body>

</html>