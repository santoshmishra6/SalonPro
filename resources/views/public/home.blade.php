<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $salon->name ?? 'SalonPro' }} — Salon & Beauty Parlour</title>

    <!-- Google Fonts: Cormorant Garamond (Editorial Serif) + Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --sp-bg: #f6f2ef;
            --sp-surface: #ffffff;
            --sp-surface-muted: #ece5e0;
            --sp-hero-brown: #6e5041;
            --sp-hero-dark: #4f372b;
            --sp-crimson: #9e2a24;
            --sp-crimson-hover: #83211c;
            --sp-charcoal: #221f1e;
            --sp-text: #221f1e;
            --sp-text-muted: #6e6560;
            --sp-border: #e3dbd5;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--sp-bg);
            color: var(--sp-text);
            overflow-x: hidden;
        }

        .font-editorial {
            font-family: 'Cormorant Garamond', serif;
            letter-spacing: 0.03em;
        }

        /* Buttons */
        .btn-crimson {
            background-color: var(--sp-crimson);
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 0.65rem 1.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .btn-crimson:hover {
            background-color: var(--sp-crimson-hover);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-pill-light {
            background-color: #fff;
            color: var(--sp-charcoal);
            border: none;
            border-radius: 50px;
            padding: 0.5rem 1.25rem;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-pill-light:hover {
            background-color: var(--sp-surface-muted);
            color: var(--sp-charcoal);
        }

        /* Hero Wrapper */
        .hero-section {
            background: radial-gradient(circle at 72% 45%, #8b6653 0%, var(--sp-hero-brown) 48%, var(--sp-hero-dark) 100%);
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .hero-nav .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.875rem;
            padding: 0.5rem 0.9rem;
        }
        .hero-nav .nav-link:hover {
            color: #fff;
        }

        .hero-title {
            font-size: clamp(2.4rem, 4.5vw, 3.65rem);
            font-weight: 600;
            line-height: 1.12;
        }

        .hero-promo-card {
            background-color: var(--sp-surface);
            color: var(--sp-charcoal);
            border-radius: 16px;
            padding: 0.9rem;
            transition: transform 0.2s ease;
        }
        .hero-promo-card:hover {
            transform: translateY(-3px);
        }

        .circle-arrow-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: var(--sp-charcoal);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            text-decoration: none;
        }

        .team-avatar-stack img,
        .team-avatar-stack .more-badge {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 2px solid var(--sp-hero-brown);
            object-fit: cover;
            margin-left: -10px;
        }
        .team-avatar-stack img:first-child {
            margin-left: 0;
        }
        .team-avatar-stack .more-badge {
            background-color: #fff;
            color: var(--sp-charcoal);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
        }

        /* Section Titles */
        .section-heading {
            font-size: clamp(1.85rem, 3vw, 2.4rem);
            font-weight: 600;
            color: var(--sp-charcoal);
        }

        /* Services Cards */
        .service-card {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            height: 290px;
            background-color: var(--sp-surface-muted);
            cursor: pointer;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 28px rgba(34, 31, 30, 0.1);
        }
        .service-card.featured-crimson {
            background-color: var(--sp-crimson);
        }
        .service-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .service-pill {
            position: absolute;
            top: 14px;
            left: 14px;
            background-color: #fff;
            color: var(--sp-charcoal);
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.35rem 0.9rem;
            border-radius: 50px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        .service-price-tag {
            position: absolute;
            bottom: 14px;
            right: 14px;
            background-color: rgba(34, 31, 30, 0.82);
            color: #fff;
            font-size: 0.78rem;
            font-weight: 500;
            padding: 0.3rem 0.75rem;
            border-radius: 50px;
            backdrop-filter: blur(4px);
        }

        /* Booking & Calendar Card */
        .calendar-box {
            background-color: var(--sp-surface);
            border-radius: 20px;
            padding: 1.5rem;
            border: 1px solid var(--sp-border);
        }
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
            text-align: center;
        }
        .calendar-day-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--sp-text-muted);
            padding-bottom: 0.5rem;
        }
        .calendar-date {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
            border-radius: 10px;
            cursor: pointer;
            color: var(--sp-charcoal);
            transition: all 0.15s ease;
        }
        .calendar-date:hover:not(.disabled) {
            background-color: var(--sp-surface-muted);
        }
        .calendar-date.active {
            background-color: var(--sp-crimson);
            color: #fff;
            font-weight: 600;
        }
        .calendar-date.disabled {
            color: #c2b9b3;
            cursor: not-allowed;
        }

        /* Dark Booking Form Card ("We will call you" / Book Appointment) */
        .booking-dark-card {
            background-color: var(--sp-charcoal);
            color: #fff;
            border-radius: 22px;
            padding: 2rem;
        }
        .booking-dark-card .form-control,
        .booking-dark-card .form-select {
            background-color: transparent;
            border: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 0;
            color: #fff;
            padding-left: 0;
            padding-right: 0;
            font-size: 0.9rem;
        }
        .booking-dark-card .form-control:focus,
        .booking-dark-card .form-select:focus {
            box-shadow: none;
            border-bottom-color: #fff;
            background-color: transparent;
            color: #fff;
        }
        .booking-dark-card .form-control::placeholder {
            color: rgba(255, 255, 255, 0.55);
        }
        .booking-dark-card .form-select option {
            background-color: var(--sp-charcoal);
            color: #fff;
        }

        /* Products Cards */
        .product-card {
            background-color: var(--sp-surface-muted);
            border-radius: 20px;
            padding: 1.25rem;
            position: relative;
            transition: transform 0.2s ease;
        }
        .product-card:hover {
            transform: translateY(-3px);
        }
        .product-img-wrap {
            height: 210px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .product-img-wrap img {
            max-height: 185px;
            object-fit: contain;
        }
        .bag-icon-btn {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.85);
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--sp-charcoal);
        }

        /* Why Choose Us Crimson Band */
        .why-us-band {
            background-color: var(--sp-crimson);
            color: #fff;
        }
        .why-us-card {
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 16px;
            padding: 1.5rem;
            height: 100%;
            background: rgba(255, 255, 255, 0.03);
        }
        .why-us-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        /* Stylist / Team Cards */
        .stylist-photo-box {
            background-color: var(--sp-surface-muted);
            border-radius: 20px;
            overflow: hidden;
            height: 290px;
        }
        .stylist-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Footer */
        .site-footer {
            background-color: var(--sp-charcoal);
            color: #fff;
        }
        .newsletter-input-group {
            background-color: rgba(255, 255, 255, 0.08);
            border-radius: 50px;
            padding: 4px;
        }
        .newsletter-input-group input {
            background: transparent;
            border: none;
            color: #fff;
            padding-left: 1rem;
            font-size: 0.85rem;
        }
        .newsletter-input-group input:focus {
            outline: none;
            box-shadow: none;
        }
        .newsletter-submit {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background-color: var(--sp-crimson);
            color: #fff;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

    {{-- ================= HERO & NAVIGATION ================= --}}
    <header class="hero-section pb-5">
        <div class="container">
            <nav class="navbar navbar-expand-lg hero-nav py-3">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <!-- Left Nav Links -->
                    <div class="collapse navbar-collapse flex-grow-0" id="salonNavbar">
                        <ul class="navbar-nav gap-lg-2">
                            <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                            <li class="nav-item"><a class="nav-link" href="#why-us">About Us</a></li>
                            <li class="nav-item"><a class="nav-link" href="#team">Our Team</a></li>
                            <li class="nav-item"><a class="nav-link" href="#products">Products</a></li>
                        </ul>
                    </div>

                    <!-- Center Brand -->
                    <a class="navbar-brand text-white font-editorial fs-3 fw-semibold mx-auto" href="{{ url('/') }}">
                        {{ strtoupper($company->name ?? 'SALONPRO') }}
                    </a>

                    <!-- Right Actions -->
                    <div class="d-flex align-items-center gap-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-pill-light">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-white text-decoration-none small me-2 d-none d-sm-inline">Login</a>
                            <a href="#booking" class="btn btn-pill-light">Book Now</a>
                        @endauth
                        <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#salonNavbar">
                            <i class="bi bi-list fs-4"></i>
                        </button>
                    </div>
                </div>
            </nav>

            <!-- Hero Main Content -->
            <div class="row align-items-center pt-4 pt-lg-5 g-4">
                <div class="col-lg-6">
                    <h1 class="hero-title mb-3">Get Hair Style<br>You Deserve</h1>
                    <a href="#booking" class="btn btn-crimson mb-4">Book appointment</a>

                    <p class="text-white-50 small mb-4" style="max-width: 440px; line-height: 1.65;">
                        Discover a world of sophistication and personalized beauty at {{ $company->name ?? 'SalonPro' }}.
                        Select your preferred branch, services, and stylist online in seconds.
                    </p>

                    <!-- Two Mini Highlight Cards -->
                    <div class="row g-3" style="max-width: 470px;">
                        <div class="col-6">
                            <div class="hero-promo-card d-flex flex-column justify-content-between h-100">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <div class="fw-bold small">New Arrivals</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">+{{ $productsCount ?? 15 }} products</div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-end justify-content-between mt-2">
                                    <img src="{{ asset('images/promo-dryer.png') }}" onerror="this.src='https://placehold.co/70x55/f6f2ef/221f1e?text=Tools'" alt="New Arrivals" class="rounded" style="height: 52px; object-fit: contain;">
                                    <a href="#products" class="circle-arrow-btn"><i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="hero-promo-card d-flex flex-column justify-content-between h-100">
                                <div class="d-flex gap-2 align-items-center">
                                    <img src="{{ asset('images/promo-style.jpg') }}" onerror="this.src='https://placehold.co/64x72/9e2a24/ffffff?text=50%25'" alt="Offer" class="rounded-3" style="width: 60px; height: 74px; object-fit: cover;">
                                    <div>
                                        <span class="text-muted d-block" style="font-size: 0.7rem;">Only Today</span>
                                        <div class="fw-bold fs-6">50% OFF</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">for hair styling</div>
                                    </div>
                                </div>
                                <div class="text-end mt-1">
                                    <a href="#booking" class="circle-arrow-btn"><i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Hero Portrait + Team Badge -->
                <div class="col-lg-6 position-relative text-center">
                    <img src="{{ asset('images/hero-model.png') }}"
                         onerror="this.src='https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=720&q=80'"
                         alt="Salon Styling"
                         class="img-fluid rounded-4"
                         style="max-height: 460px; object-fit: cover;">

                    <div class="position-absolute bottom-0 end-0 mb-3 me-3 text-end">
                        <div class="small text-white-50 mb-1">Join our team</div>
                        <div class="team-avatar-stack d-inline-flex align-items-center">
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80" alt="Stylist">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80" alt="Stylist">
                            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=100&q=80" alt="Stylist">
                            <a href="{{ route('register') }}" class="more-badge text-decoration-none" title="Register Salon">+</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- ================= OUR SERVICES ================= --}}
    <section id="services" class="py-5">
        <div class="container py-lg-3">
            <div class="row g-4 align-items-start">
                <div class="col-lg-3">
                    <h2 class="section-heading mb-3">Our Services</h2>
                    <p class="text-muted small mb-4" style="line-height: 1.65;">
                        Beyond haircuts, discover a comprehensive range of beauty, spa, and bridal treatments tailored to you.
                    </p>
                    <a href="#booking" class="btn btn-crimson btn-sm">Explore All Services</a>
                </div>

                <div class="col-lg-9">
                    <div class="row g-3">
                        @forelse($services ?? [] as $index => $service)
                            <div class="col-md-4">
                                <div class="service-card {{ $index === 0 ? 'featured-crimson' : '' }} select-service-card"
                                     data-service-id="{{ $service->id }}"
                                     data-service-name="{{ $service->name }}">
                                    <span class="service-pill">{{ $service->name }}</span>
                                    <img src="{{ $service->image_url ?? 'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=500&q=80' }}" alt="{{ $service->name }}">
                                    <span class="service-price-tag">₹{{ number_format($service->price, 0) }} • {{ $service->duration }} min</span>
                                </div>
                            </div>
                        @empty
                            <!-- Fallback Static Showcase Cards -->
                            <div class="col-md-4">
                                <div class="service-card featured-crimson select-service-card" data-service-id="1">
                                    <span class="service-pill">Haircuts</span>
                                    <img src="https://images.unsplash.com/photo-1595476108010-b4d1f102b1b1?auto=format&fit=crop&w=500&q=80" alt="Haircuts">
                                    <span class="service-price-tag">From ₹499 • 45 min</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="service-card select-service-card" data-service-id="2">
                                    <span class="service-pill">Hairstyles</span>
                                    <img src="https://images.unsplash.com/photo-1522337660859-02fbefca4702?auto=format&fit=crop&w=500&q=80" alt="Hairstyles">
                                    <span class="service-price-tag">From ₹899 • 60 min</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="service-card select-service-card" data-service-id="3">
                                    <span class="service-pill">Coloring</span>
                                    <img src="https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&w=500&q=80" alt="Coloring">
                                    <span class="service-price-tag">From ₹1,999 • 90 min</span>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= ONLINE BOOKING & WORKING HOURS ================= --}}
    <section id="booking" class="py-5">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <!-- Left Column: Intro + Photo -->
                <div class="col-lg-3 d-flex flex-column justify-content-between">
                    <div>
                        <h2 class="section-heading mb-3">Booking</h2>
                        <p class="text-muted small mb-4" style="line-height: 1.65;">
                            Ready for a transformative experience? Pick a date, choose your branch & service, and lock your slot in real time.
                        </p>
                    </div>
                    <div class="rounded-4 overflow-hidden" style="height: 210px; background-color: var(--sp-surface-muted);">
                        <img src="https://images.unsplash.com/photo-1519699047748-de8e457a634e?auto=format&fit=crop&w=500&q=80"
                             alt="Hair Care"
                             class="w-100 h-100"
                             style="object-fit: cover;">
                    </div>
                </div>

                <!-- Middle Column: Interactive Date Picker + Working Hours -->
                <div class="col-lg-4 d-flex flex-column justify-content-between">
                    <div class="calendar-box mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <button type="button" class="btn btn-sm btn-light rounded-circle" id="prevMonthBtn"><i class="bi bi-chevron-left"></i></button>
                            <span class="fw-semibold small" id="calendarMonthLabel">December 2026</span>
                            <button type="button" class="btn btn-sm btn-light rounded-circle" id="nextMonthBtn"><i class="bi bi-chevron-right"></i></button>
                        </div>

                        <div class="calendar-grid mb-1">
                            <div class="calendar-day-label">Mon</div>
                            <div class="calendar-day-label">Tue</div>
                            <div class="calendar-day-label">Wed</div>
                            <div class="calendar-day-label">Thu</div>
                            <div class="calendar-day-label">Fri</div>
                            <div class="calendar-day-label">Sat</div>
                            <div class="calendar-day-label">Sun</div>
                        </div>
                        <div class="calendar-grid" id="calendarDaysContainer">
                            <!-- Populated via jQuery -->
                        </div>
                    </div>

                    <!-- Working Hours -->
                    <div>
                        <h5 class="fw-semibold mb-3">Working Hours</h5>
                        <div class="d-flex justify-content-between small py-2 border-bottom">
                            <span class="text-muted">Working Days</span>
                            <span class="fw-semibold">{{ $salon->weekday_hours ?? '9AM - 9PM' }}</span>
                        </div>
                        <div class="d-flex justify-content-between small py-2 border-bottom">
                            <span class="text-muted">Saturday</span>
                            <span class="fw-semibold">{{ $salon->saturday_hours ?? '10AM - 9PM' }}</span>
                        </div>
                        <div class="d-flex justify-content-between small py-2">
                            <span class="text-muted">Sunday</span>
                            <span class="fw-semibold text-danger">{{ $salon->sunday_hours ?? '10AM - 6PM' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Dark Appointment Booking Card -->
                <div class="col-lg-5">
                    <div class="booking-dark-card h-100 d-flex flex-column justify-content-between">
                        <div>
                            <h3 class="h4 fw-semibold mb-1">Book Your Appointment</h3>
                            <p class="small text-white-50 mb-4">Instant slot check across branches and stylists</p>

                            <div id="bookingAlert" class="alert d-none py-2 px-3 small" role="alert"></div>

                            <form id="publicBookingForm">
                                @csrf
                                <input type="hidden" name="appointment_date" id="selectedDateInput" value="{{ now()->format('Y-m-d') }}">

                                <div class="row g-3">
                                    <!-- Branch Selection (Multi-Tenant Salon Branch) -->
                                    <div class="col-md-6">
                                        <select class="form-select" name="salon_id" id="salonSelect" required>
                                            <option value="">Select Branch</option>
                                            @forelse($salons ?? [] as $branch)
                                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                            @empty
                                                <option value="1" selected>Main Studio Branch</option>
                                            @endforelse
                                        </select>
                                    </div>

                                    <!-- Service Selection -->
                                    <div class="col-md-6">
                                        <select class="form-select" name="service_id" id="serviceSelect" required>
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

                                    <!-- Employee / Stylist + Time Slot -->
                                    <div class="col-md-6">
                                        <select class="form-select" name="employee_id" id="employeeSelect">
                                            <option value="">Any Available Stylist</option>
                                            @foreach($employees ?? [] as $emp)
                                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <select class="form-select" name="start_time" id="timeSlotSelect" required>
                                            <option value="">Select Time Slot</option>
                                            <option value="10:00">10:00 AM</option>
                                            <option value="11:30">11:30 AM</option>
                                            <option value="13:00">01:00 PM</option>
                                            <option value="15:00">03:00 PM</option>
                                            <option value="17:00">05:00 PM</option>
                                        </select>
                                    </div>

                                    <!-- Customer Info -->
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="customer_name" placeholder="Full Name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="tel" class="form-control" name="customer_phone" placeholder="Phone Number" required>
                                    </div>
                                    <div class="col-12">
                                        <input type="email" class="form-control" name="customer_email" placeholder="Email Address (for confirmation)">
                                    </div>
                                </div>

                                <div class="mt-4 pt-2">
                                    <button type="submit" class="btn btn-pill-light px-4 py-2" id="submitBookingBtn">
                                        Book appointment
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= OUR PRODUCTS ================= --}}
    <section id="products" class="py-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
                <div>
                    <h2 class="section-heading mb-1">Our products</h2>
                    <p class="text-muted small mb-0">Experience the difference with salon-grade care formulas recommended by our stylists.</p>
                </div>
                <a href="#booking" class="btn btn-crimson btn-sm">View Catalog</a>
            </div>

            <div class="row g-4">
                @forelse($products ?? [] as $product)
                    <div class="col-md-4">
                        <div class="product-card">
                            <button type="button" class="bag-icon-btn" title="Inquire in Salon"><i class="bi bi-bag"></i></button>
                            <div class="product-img-wrap">
                                <img src="{{ $product->image_url ?? 'https://placehold.co/220x220/ece5e0/221f1e?text=Salon+Care' }}" alt="{{ $product->name }}">
                            </div>
                            <div class="mt-2">
                                <div class="fw-semibold small">{{ $product->name }}</div>
                                <div class="fw-bold small mt-1">₹{{ number_format($product->selling_price, 0) }}</div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-4">
                        <div class="product-card">
                            <button type="button" class="bag-icon-btn"><i class="bi bi-bag"></i></button>
                            <div class="product-img-wrap">
                                <img src="https://images.unsplash.com/photo-1522338242992-e1a54906a8da?auto=format&fit=crop&w=400&q=80" class="rounded-3" alt="Hot Air Comb">
                            </div>
                            <div class="mt-2">
                                <div class="fw-semibold small">Ionic Hot Air Styler</div>
                                <div class="fw-bold small mt-1">₹3,499</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="product-card">
                            <button type="button" class="bag-icon-btn"><i class="bi bi-bag"></i></button>
                            <div class="product-img-wrap">
                                <img src="https://images.unsplash.com/photo-1608248597279-f99d160bfcbc?auto=format&fit=crop&w=400&q=80" class="rounded-3" alt="Repair Shampoo">
                            </div>
                            <div class="mt-2">
                                <div class="fw-semibold small">Keratin Repair Shampoo</div>
                                <div class="fw-bold small mt-1">₹1,250</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="product-card">
                            <button type="button" class="bag-icon-btn"><i class="bi bi-bag"></i></button>
                            <div class="product-img-wrap">
                                <img src="https://images.unsplash.com/photo-1571781926291-c477ebfd024b?auto=format&fit=crop&w=400&q=80" class="rounded-3" alt="Volume Conditioner">
                            </div>
                            <div class="mt-2">
                                <div class="fw-semibold small">Botanical Volume Conditioner</div>
                                <div class="fw-bold small mt-1">₹1,390</div>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ================= WHY CHOOSE US (CRIMSON BAND) ================= --}}
    <section id="why-us" class="why-us-band py-5">
        <div class="container py-lg-3">
            <div class="row g-4 align-items-center">
                <div class="col-lg-4">
                    <h2 class="section-heading text-white mb-3">Why Choose Us</h2>
                    <p class="small text-white-50 mb-4" style="line-height: 1.7;">
                        Powered by SalonPro's smart scheduling and client care records, every visit is tailored to your hair profile, preferred stylist, and loyalty rewards.
                    </p>
                    <a href="#booking" class="btn btn-pill-light">Book appointment</a>
                </div>

                <div class="col-lg-8">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="why-us-card d-flex gap-3 align-items-start">
                                <div class="why-us-icon"><i class="bi bi-scissors"></i></div>
                                <p class="small mb-0 text-white-50" style="line-height: 1.6;">
                                    Certified senior stylists trained in precision cutting, balayage, and modern bridal artistry.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="why-us-card d-flex gap-3 align-items-start">
                                <div class="why-us-icon"><i class="bi bi-calendar2-check"></i></div>
                                <p class="small mb-0 text-white-50" style="line-height: 1.6;">
                                    Zero waiting time with real-time slot locking across all branches and instant SMS/email confirmations.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="why-us-card d-flex gap-3 align-items-start">
                                <div class="why-us-icon"><i class="bi bi-stars"></i></div>
                                <p class="small mb-0 text-white-50" style="line-height: 1.6;">
                                    Personalized service history and formula notes saved securely so your look stays consistent every visit.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="why-us-card d-flex gap-3 align-items-start">
                                <div class="why-us-icon"><i class="bi bi-droplet-half"></i></div>
                                <p class="small mb-0 text-white-50" style="line-height: 1.6;">
                                    Dermatologically tested, sulfate-free professional care products for lasting shine and scalp health.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= OUR TEAM ================= --}}
    <section id="team" class="py-5">
        <div class="container py-lg-3">
            <div class="row g-4 align-items-start">
                <div class="col-lg-3">
                    <h2 class="section-heading mb-3">Our Team</h2>
                    <p class="text-muted small mb-4" style="line-height: 1.65;">
                        Meet the creative specialists behind every transformation across our salon branches.
                    </p>
                    <a href="#booking" class="btn btn-crimson btn-sm">Book with a Stylist</a>
                </div>

                <div class="col-lg-9">
                    <div class="row g-3">
                        @forelse($employees ?? [] as $stylist)
                            <div class="col-md-4">
                                <div class="stylist-photo-box mb-2">
                                    <img src="{{ $stylist->avatar_url ?? 'https://images.unsplash.com/photo-1580618672591-eb180b1a973f?auto=format&fit=crop&w=500&q=80' }}" alt="{{ $stylist->name }}">
                                </div>
                                <div class="fw-semibold small">{{ $stylist->name }}</div>
                                <div class="text-muted" style="font-size: 0.78rem;">{{ $stylist->designation ?? 'Senior Hairdresser' }}</div>
                            </div>
                        @empty
                            <div class="col-md-4">
                                <div class="stylist-photo-box mb-2">
                                    <img src="https://images.unsplash.com/photo-1595959183082-7b570b7e08e2?auto=format&fit=crop&w=500&q=80" alt="Olivia Smith">
                                </div>
                                <div class="fw-semibold small">Olivia Smith</div>
                                <div class="text-muted" style="font-size: 0.78rem;">Creative Hair Director</div>
                            </div>
                            <div class="col-md-4">
                                <div class="stylist-photo-box mb-2">
                                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=500&q=80" alt="Amelia Brown">
                                </div>
                                <div class="fw-semibold small">Amelia Brown</div>
                                <div class="text-muted" style="font-size: 0.78rem;">Color & Keratin Specialist</div>
                            </div>
                            <div class="col-md-4">
                                <div class="stylist-photo-box mb-2">
                                    <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=500&q=80" alt="Emily Walker">
                                </div>
                                <div class="fw-semibold small">Emily Walker</div>
                                <div class="text-muted" style="font-size: 0.78rem;">Bridal & Skin Aesthetician</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= FOOTER ================= --}}
    <footer class="site-footer pt-5 pb-4">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                <!-- Location Preview -->
                <div class="col-lg-4">
                    <div class="rounded-4 overflow-hidden bg-dark border border-secondary border-opacity-25 d-flex align-items-center justify-content-center" style="height: 165px;">
                        <div class="text-center p-3">
                            <i class="bi bi-geo-alt-fill text-danger fs-3"></i>
                            <div class="small fw-semibold mt-1">{{ $salon->address ?? '120 Studio Avenue, Central District' }}</div>
                            <a href="#booking" class="small text-white-50 text-decoration-underline">View Branch Hours</a>
                        </div>
                    </div>
                </div>

                <!-- Contact & Visit -->
                <div class="col-lg-4">
                    <h6 class="fw-semibold mb-2">Contact Us</h6>
                    <p class="small text-white-50 mb-1">{{ $salon->phone ?? '+91 98765 43210' }}</p>
                    <p class="small text-white-50 mb-3">{{ $salon->email ?? 'hello@salonpro.app' }}</p>

                    <h6 class="fw-semibold mb-2">Visit Us</h6>
                    <p class="small text-white-50 mb-3">{{ $salon->address ?? '120 Studio Avenue, Central District' }}</p>

                    <div class="d-flex gap-3 text-white-50">
                        <a href="#" class="text-white-50"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white-50"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white-50"><i class="bi bi-whatsapp"></i></a>
                        <a href="#" class="text-white-50"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <!-- Brand CTA & Newsletter -->
                <div class="col-lg-4 text-lg-end">
                    <div class="font-editorial fs-2 fw-semibold mb-2">{{ strtoupper($company->name ?? 'SALONPRO') }}</div>
                    <a href="#booking" class="btn btn-pill-light mb-4">Book Your Consultation</a>

                    <div class="text-start text-lg-end">
                        <label class="small text-white-50 d-block mb-2">Subscribe to offers & style tips</label>
                        <form class="newsletter-input-group d-flex align-items-center ms-lg-auto" style="max-width: 310px;">
                            <input type="email" class="form-control" placeholder="Email address" required>
                            <button type="submit" class="newsletter-submit"><i class="bi bi-arrow-right"></i></button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 small text-white-50">
                <span>Copyright © {{ date('Y') }} {{ $company->name ?? 'SalonPro' }}. Powered by SalonPro SaaS.</span>
                <div class="d-flex gap-3 mt-2 mt-sm-0">
                    <a href="{{ route('login') }}" class="text-white-50 text-decoration-none">Staff Portal</a>
                    <a href="{{ route('register') }}" class="text-white-50 text-decoration-none">Register Your Salon</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS + jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(function () {
            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });

            // 1. Interactive Booking Calendar
            let currentDate = new Date();
            let selectedDateStr = $('#selectedDateInput').val();

            function renderCalendar(dateObj) {
                const year = dateObj.getFullYear();
                const month = dateObj.getMonth();
                const monthNames = [
                    'January', 'February', 'March', 'April', 'May', 'June',
                    'July', 'August', 'September', 'October', 'November', 'December'
                ];
                $('#calendarMonthLabel').text(`${monthNames[month]} ${year}`);

                const firstDay = new Date(year, month, 1).getDay();
                const startOffset = firstDay === 0 ? 6 : firstDay - 1; // Monday-first
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                const today = new Date();
                today.setHours(0, 0, 0, 0);

                let html = '';
                for (let i = 0; i < startOffset; i++) {
                    html += `<div></div>`;
                }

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

            $('#prevMonthBtn').on('click', function () {
                currentDate.setMonth(currentDate.getMonth() - 1);
                renderCalendar(currentDate);
            });

            $('#nextMonthBtn').on('click', function () {
                currentDate.setMonth(currentDate.getMonth() + 1);
                renderCalendar(currentDate);
            });

            $(document).on('click', '.calendar-date:not(.disabled)', function () {
                $('.calendar-date').removeClass('active');
                $(this).addClass('active');
                selectedDateStr = $(this).data('date');
                $('#selectedDateInput').val(selectedDateStr);
                fetchAvailableSlots();
            });

            // 2. Clicking a Service Card pre-selects it & scrolls to Booking
            $('.select-service-card').on('click', function () {
                const serviceId = $(this).data('service-id');
                $('#serviceSelect').val(serviceId).trigger('change');
                document.getElementById('booking').scrollIntoView({ behavior: 'smooth' });
            });

            // 3. Fetch Available Slots via AJAX when Branch / Service / Stylist / Date changes
            function fetchAvailableSlots() {
                const salonId = $('#salonSelect').val();
                const serviceId = $('#serviceSelect').val();
                const employeeId = $('#employeeSelect').val();
                const date = $('#selectedDateInput').val();

                if (!salonId || !serviceId || !date) return;

                $.get("{{ url('/api/public/available-slots') }}", {
                    salon_id: salonId,
                    service_id: serviceId,
                    employee_id: employeeId,
                    date: date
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

            // 4. Submit Online Booking via AJAX
            $('#publicBookingForm').on('submit', function (e) {
                e.preventDefault();
                const $btn = $('#submitBookingBtn');
                const $alert = $('#bookingAlert');

                $btn.prop('disabled', true).text('Booking...');
                $alert.addClass('d-none').removeClass('alert-success alert-danger');

                $.post("{{ url('/appointments/book') }}", $(this).serialize())
                    .done(function (res) {
                        $alert.removeClass('d-none').addClass('alert-success')
                              .text(res.message || 'Appointment booked! Check your email for confirmation.');
                        $('#publicBookingForm')[0].reset();
                    })
                    .fail(function (xhr) {
                        const msg = xhr.responseJSON?.message || 'Selected slot is no longer available. Please pick another time.';
                        $alert.removeClass('d-none').addClass('alert-danger').text(msg);
                    })
                    .always(function () {
                        $btn.prop('disabled', false).text('Book appointment');
                    });
            });
        });
    </script>
</body>
</html>