@php
    $brandName = config('app.name');
    $brandName = (!$brandName || $brandName === 'Laravel') ? 'UiTM NR Housing' : $brandName;
    $heroProp = $featuredProperties->first();
    $heroCapacity = $heroProp ? (int) $heroProp->rooms->whereNull('archived_at')->sum('capacity') : 0;
    $heroOccupied = $heroProp ? $heroProp->rooms->whereNull('archived_at')->sum(fn ($r) => $r->tenants->where('status', 'active')->count()) : 0;
    $heroVacancies = $heroProp ? $heroProp->rooms->whereNull('archived_at')->sum(fn ($r) => $r->vacancies_count) : 0;
    $heroPerPax = ($heroProp && $heroCapacity > 0) ? (int) round($heroProp->monthly_rent / $heroCapacity) : null;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $brandName }} — Verified Off-Campus Accommodation</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-uitm.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* =====================================================================
           UiTM NR Housing — 60fps GPU-Composited Obsidian-Teal Landing System
           Zero main-thread blur/conic repaints · Butter-smooth scroll
           ===================================================================== */
        :root {
            --lp-bg: #031518;
            --lp-bg-elevated: #062126;
            --lp-bg-card: rgba(6, 33, 38, 0.88);
            --lp-border: rgba(130, 236, 228, 0.14);
            --lp-text-primary: #F2FFFE;
            --lp-text-secondary: #B7DFDC;
            --lp-text-muted: #7BB5B0;
            --lp-accent: #2ED4C7;
            --lp-accent-soft: #82ECE4;
            --lp-ease-out: cubic-bezier(0.22, 1, 0.36, 1);
            --lp-ease-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        html, body {
            overflow-x: clip;
            background-color: var(--lp-bg);
            color: var(--lp-text-primary);
        }

        .lp-text-primary { color: var(--lp-text-primary); }
        .lp-text-secondary { color: var(--lp-text-secondary); }
        .lp-text-muted { color: var(--lp-text-muted); }
        .lp-text-accent { color: var(--lp-accent); }
        .lp-text-aqua { color: var(--lp-accent-soft); }

        /* Page Transition Overlay (smooth dark glide when navigating to Login/Register) */
        .lp-page-curtain {
            position: fixed;
            inset: 0;
            z-index: 100;
            background: #031518;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.24s ease;
        }
        .lp-page-curtain.is-active {
            opacity: 1;
            pointer-events: auto;
        }

        /* Living Interactive Background Canvas (Single GPU Layer, 60fps) */
        #lp-living-canvas {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        /* Top Scroll Progress Hairline */
        .lp-progress {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 2.5px;
            z-index: 70;
            pointer-events: none;
        }
        .lp-progress__bar {
            height: 100%;
            width: 100%;
            background: linear-gradient(90deg, #0FA3A8, #2ED4C7, #82ECE4);
            transform-origin: left center;
            transform: scaleX(0);
            will-change: transform;
        }

        /* Sticky Dark Navbar (Single lightweight blur layer) */
        .lp-nav {
            background: rgba(3, 21, 24, 0.72);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(130, 236, 228, 0.10);
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }
        .lp-nav.is-scrolled {
            background: rgba(3, 21, 24, 0.94);
            border-bottom: 1px solid rgba(130, 236, 228, 0.20);
            box-shadow: 0 12px 32px -12px rgba(0, 0, 0, 0.6);
        }
        .lp-nav-link {
            position: relative;
            padding-block: 0.25rem;
            transition: color 0.2s ease;
        }
        .lp-nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -2px;
            height: 2px;
            border-radius: 999px;
            background: #2ED4C7;
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.28s var(--lp-ease-out);
        }
        .lp-nav-link.is-active {
            color: #2ED4C7;
        }
        .lp-nav-link.is-active::after {
            transform: scaleX(1);
        }

        /* GPU-Composited Border Beam Card (uses transform: rotate — ZERO scroll lag!) */
        @keyframes lp-spin-gpu {
            from { transform: translate(-50%, -50%) rotate(0deg); }
            to { transform: translate(-50%, -50%) rotate(360deg); }
        }
        .lp-beam-card {
            position: relative;
            border-radius: 1.75rem;
            padding: 1.5px;
            overflow: hidden;
            background: rgba(130, 236, 228, 0.14);
            box-shadow: 0 28px 60px -22px rgba(0, 0, 0, 0.75);
            contain: paint;
        }
        .lp-beam-card::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 170%;
            aspect-ratio: 1 / 1;
            background: conic-gradient(
                from 0deg,
                transparent 0deg,
                transparent 210deg,
                rgba(46, 212, 199, 0.92) 275deg,
                rgba(130, 236, 228, 0.45) 315deg,
                transparent 360deg
            );
            animation: lp-spin-gpu 7s linear infinite;
            will-change: transform;
            pointer-events: none;
        }
        .lp-beam-card__inner {
            position: relative;
            z-index: 1;
            border-radius: calc(1.75rem - 1.5px);
            background: linear-gradient(160deg, #07262B 0%, #04191C 100%);
        }

        /* Cursor-Tracking Spotlight Card (GPU composited, zero backdrop-blur) */
        .lp-spotlight {
            position: relative;
            border-radius: 1.5rem;
            background: var(--lp-bg-card);
            border: 1px solid var(--lp-border);
            overflow: hidden;
            transition: transform 0.28s var(--lp-ease-out), border-color 0.28s ease;
        }
        .lp-spotlight::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(
                440px circle at var(--mx, 50%) var(--my, 50%),
                rgba(46, 212, 199, 0.16),
                transparent 48%
            );
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
            z-index: 0;
        }
        .lp-spotlight:hover::before {
            opacity: 1;
        }
        .lp-spotlight:hover {
            transform: translateY(-4px);
            border-color: rgba(46, 212, 199, 0.42);
        }
        .lp-spotlight > * {
            position: relative;
            z-index: 1;
        }

        /* Hero Staggered Entrance */
        @keyframes lp-rise {
            from { opacity: 0; transform: translateY(22px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes lp-ken-burns {
            from { transform: scale(1.07); }
            to { transform: scale(1.0); }
        }
        .lp-hero-img { animation: lp-ken-burns 14s var(--lp-ease-out) forwards; will-change: transform; }
        .lp-stagger-1 { animation: lp-rise 0.7s var(--lp-ease-out) 0.04s both; }
        .lp-stagger-2 { animation: lp-rise 0.7s var(--lp-ease-out) 0.14s both; }
        .lp-stagger-3 { animation: lp-rise 0.7s var(--lp-ease-out) 0.24s both; }
        .lp-stagger-4 { animation: lp-rise 0.75s var(--lp-ease-out) 0.34s both; }
        .lp-stagger-card { animation: lp-rise 0.85s var(--lp-ease-out) 0.20s both; }

        /* Full-Height Biometric Laser Scan (Scans 100% top-to-bottom of the audit box!) */
        @keyframes lp-full-scan {
            0% { transform: translateY(-100%); }
            50% { transform: translateY(100%); }
            100% { transform: translateY(-100%); }
        }
        .lp-scan-sweep {
            position: absolute;
            inset: 0;
            pointer-events: none;
            animation: lp-full-scan 6.8s ease-in-out infinite;
            will-change: transform;
        }
        .lp-scan-sweep::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to bottom,
                transparent 0%,
                rgba(46, 212, 199, 0.04) 55%,
                rgba(46, 212, 199, 0.22) 96%,
                rgba(130, 236, 228, 0.95) 100%
            );
            border-bottom: 2px solid #2ED4C7;
            box-shadow: 0 4px 18px rgba(46, 212, 199, 0.65);
        }

        /* Kinetic Marquee (GPU-only translate3d) */
        @keyframes lp-marquee {
            from { transform: translate3d(0, 0, 0); }
            to { transform: translate3d(-50%, 0, 0); }
        }
        .lp-marquee-track {
            display: flex;
            width: max-content;
            animation: lp-marquee 30s linear infinite;
            will-change: transform;
        }
        .lp-marquee-wrap:hover .lp-marquee-track {
            animation-play-state: paused;
        }

        /* Section-to-Section Cinematic Transitions (Depth-Scale + Glowing Beam Divider) */
        .lp-divider-beam {
            height: 1px;
            width: 100%;
            background: linear-gradient(90deg, transparent 0%, rgba(46, 212, 199, 0.55) 50%, transparent 100%);
            transform-origin: center;
        }
        .js-motion .lp-divider-beam {
            transform: scaleX(0);
            opacity: 0;
            transition: transform 0.9s var(--lp-ease-out), opacity 0.7s ease;
        }
        .js-motion .lp-divider-beam.is-visible {
            transform: scaleX(1);
            opacity: 1;
        }

        .js-motion [data-section-stage] {
            opacity: 0;
            transform: translateY(34px) scale(0.985);
            transition:
                opacity 0.75s var(--lp-ease-out),
                transform 0.75s var(--lp-ease-out);
        }
        .js-motion [data-section-stage].is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .js-motion [data-reveal] {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 0.65s var(--lp-ease-out), transform 0.65s var(--lp-ease-out);
        }
        .js-motion [data-reveal].is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        .js-motion [data-reveal-delay="1"] { transition-delay: 0.07s; }
        .js-motion [data-reveal-delay="2"] { transition-delay: 0.14s; }
        .js-motion [data-reveal-delay="3"] { transition-delay: 0.21s; }

        /* Tactile Buttons */
        .lp-btn-primary {
            background: linear-gradient(135deg, #2ED4C7 0%, #0FA3A8 55%, #0B7A7E 100%);
            color: #03191C;
            font-weight: 800;
            border: 1px solid rgba(130, 236, 228, 0.55);
            box-shadow: 0 10px 26px -8px rgba(46, 212, 199, 0.52), inset 0 1px 0 rgba(255, 255, 255, 0.45);
            transition: transform 0.18s var(--lp-ease-spring), filter 0.2s ease;
        }
        .lp-btn-primary:hover {
            transform: translateY(-2px);
            filter: brightness(1.07);
        }
        .lp-btn-primary:active {
            transform: translateY(1px) scale(0.985);
        }

        .lp-btn-glass {
            background: rgba(255, 255, 255, 0.08);
            color: var(--lp-text-primary);
            border: 1px solid rgba(130, 236, 228, 0.25);
            transition: transform 0.18s var(--lp-ease-spring), background-color 0.2s ease, border-color 0.2s ease;
        }
        .lp-btn-glass:hover {
            transform: translateY(-2px);
            background: rgba(46, 212, 199, 0.15);
            border-color: rgba(46, 212, 199, 0.55);
        }
        .lp-btn-glass:active {
            transform: translateY(1px) scale(0.985);
        }

        .lp-media-zoom {
            transition: transform 0.55s var(--lp-ease-out);
        }
        .group:hover .lp-media-zoom {
            transform: scale(1.05);
        }

        #lp-tilt-card {
            transition: transform 0.22s var(--lp-ease-out);
        }

        @media (prefers-reduced-motion: reduce) {
            #lp-living-canvas { display: none; }
            .lp-hero-img, .lp-stagger-1, .lp-stagger-2, .lp-stagger-3, .lp-stagger-4,
            .lp-stagger-card, .lp-beam-card::before, .lp-scan-sweep, .lp-marquee-track {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
            .js-motion [data-section-stage],
            .js-motion [data-reveal],
            .js-motion .lp-divider-beam {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>

    <script>
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('js-motion');
        }
    </script>
</head>

<body class="font-sans antialiased selection:bg-[#2ED4C7] selection:text-[#031518]"
    x-data="{
        scrolled: false,
        activeSection: 'hero',
        activeRole: 'students',
        mobileMenu: false,
        pdpaModal: false
    }"
    @keydown.escape.window="pdpaModal = false"
    @scroll.window.passive="scrolled = window.scrollY > 20">

    <!-- Smooth Page Exit Curtain -->
    <div id="lp-page-curtain" class="lp-page-curtain" aria-hidden="true"></div>

    <!-- Living Interactive Teal Constellation & Floating Glow Particles Canvas -->
    <canvas id="lp-living-canvas" aria-hidden="true"></canvas>

    <!-- Top Scroll Progress Hairline -->
    <div class="lp-progress" aria-hidden="true">
        <div class="lp-progress__bar" id="lp-progress-bar"></div>
    </div>

    <!-- ===================================================================== -->
    <!-- STICKY DARK NAVBAR WITH LIVE ACTIVE SECTION TRACKING                  -->
    <!-- ===================================================================== -->
    <header class="lp-nav fixed top-0 inset-x-0 z-50" :class="{ 'is-scrolled': scrolled }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-[4.5rem] flex items-center justify-between gap-4">
            <a href="#hero" class="flex items-center gap-3 shrink-0 group">
                <div class="w-9 h-9 rounded-xl bg-white p-1.5 flex items-center justify-center shadow-md transition-transform duration-200 group-hover:scale-105">
                    <img src="{{ asset('images/favicon-uitm.png') }}" alt="UiTM Crest" class="w-full h-full object-contain">
                </div>
                <span class="text-sm sm:text-base font-extrabold lp-text-primary tracking-tight">
                    {{ $brandName }}
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold lp-text-secondary">
                <a href="#features" class="lp-nav-link hover:text-[#2ED4C7]" :class="{ 'is-active': activeSection === 'features' }">Platform</a>
                <a href="#listings" class="lp-nav-link hover:text-[#2ED4C7]" :class="{ 'is-active': activeSection === 'listings' }">Verified Homes</a>
                <a href="#how-it-works" class="lp-nav-link hover:text-[#2ED4C7]" :class="{ 'is-active': activeSection === 'how-it-works' }">How It Works</a>
            </nav>

            <div class="hidden sm:flex items-center gap-3 shrink-0">
                <a href="{{ route('login') }}" data-page-transition
                    class="px-4 py-2 rounded-xl text-xs font-bold lp-text-secondary hover:text-white hover:bg-white/10 transition-colors">
                    Sign In
                </a>
                <a href="{{ route('register') }}" data-page-transition
                    class="lp-btn-primary px-4 py-2.5 rounded-xl text-xs inline-flex items-center gap-1.5">
                    <span>Register as Landlord</span>
                </a>
            </div>

            <button type="button" @click="mobileMenu = !mobileMenu"
                class="sm:hidden p-2 rounded-xl lp-text-primary hover:bg-white/10 transition-colors cursor-pointer"
                aria-label="Toggle navigation menu">
                <svg x-show="!mobileMenu" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="mobileMenu" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div x-show="mobileMenu" x-transition style="display: none;"
            class="sm:hidden px-4 pb-5 pt-2 space-y-2 border-t border-white/10"
            style="background: rgba(3, 21, 24, 0.97);">
            <a href="#features" @click="mobileMenu = false" class="block px-3 py-2.5 rounded-xl text-sm font-semibold lp-text-secondary hover:bg-white/10">Platform</a>
            <a href="#listings" @click="mobileMenu = false" class="block px-3 py-2.5 rounded-xl text-sm font-semibold lp-text-secondary hover:bg-white/10">Verified Homes</a>
            <a href="#how-it-works" @click="mobileMenu = false" class="block px-3 py-2.5 rounded-xl text-sm font-semibold lp-text-secondary hover:bg-white/10">How It Works</a>
            <div class="pt-2 flex flex-col gap-2">
                <a href="{{ route('login') }}" data-page-transition class="lp-btn-glass text-center py-2.5 rounded-xl text-xs font-bold">Sign In</a>
                <a href="{{ route('register') }}" data-page-transition class="lp-btn-primary text-center py-2.5 rounded-xl text-xs">Register as Landlord</a>
            </div>
        </div>
    </header>

    <!-- Main Content Wrapper (Above Living Canvas) -->
    <main class="relative z-10">

        <!-- ================================================================= -->
        <!-- SECTION 1: HERO STAGE                                             -->
        <!-- ================================================================= -->
        <section id="hero" data-track-section="hero"
            class="relative min-h-[min(100svh,860px)] flex items-center pt-24 pb-16 sm:pt-28 sm:pb-20 overflow-hidden">
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
                @if (file_exists(public_path('images/landing-hero.jpg')))
                    <img src="{{ asset('images/landing-hero.jpg') }}"
                        alt="Modern off-campus student homes near UiTM Melaka Jasin Campus"
                        class="lp-hero-img w-full h-full object-cover object-center opacity-35">
                @endif
                <div class="absolute inset-0"
                    style="background: linear-gradient(108deg, rgba(3, 21, 24, 0.94) 0%, rgba(3, 21, 24, 0.82) 48%, rgba(6, 44, 48, 0.58) 80%, rgba(3, 21, 24, 0.88) 100%);">
                </div>
                <div class="absolute inset-x-0 bottom-0 h-36"
                    style="background: linear-gradient(to top, #031518 0%, transparent 100%);"></div>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

                    <!-- Left Column -->
                    <div class="lg:col-span-7 space-y-6 min-w-0">
                        <h1 class="lp-stagger-1 text-4xl sm:text-5xl lg:text-[3.75rem] font-black lp-text-primary tracking-tight leading-[1.05] [overflow-wrap:break-word]">
                            Off-campus housing,<br>
                            <span class="bg-clip-text text-transparent"
                                style="background-image: linear-gradient(95deg, #2ED4C7 0%, #82ECE4 55%, #D9FAF6 100%);">
                                verified and handled.
                            </span>
                        </h1>

                        <p class="lp-stagger-2 text-base sm:text-lg lp-text-secondary max-w-xl leading-relaxed">
                            Browse URHP-verified rental homes near UiTM Melaka Jasin Campus, match with compatible housemates, and manage digital tenancy agreements in one place.
                        </p>

                        <div class="lp-stagger-3 flex flex-wrap items-center gap-3.5 pt-1">
                            <a href="{{ route('login') }}" data-page-transition
                                class="lp-btn-primary px-6 py-3.5 rounded-2xl text-sm inline-flex items-center gap-2">
                                <span>Sign In to Portal</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                            <a href="#how-it-works"
                                class="lp-btn-glass px-6 py-3.5 rounded-2xl text-sm font-bold inline-flex items-center gap-2">
                                <span>See How It Works</span>
                            </a>
                        </div>

                        <!-- Clear Live Database Metrics -->
                        <div class="lp-stagger-4 pt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 max-w-xl">
                            <div class="rounded-2xl px-4 py-3.5 border border-white/12" style="background: rgba(6, 33, 38, 0.86);">
                                <p class="text-2xl sm:text-3xl font-black lp-text-primary tabular-nums"
                                    data-count-to="{{ $verifiedPropertiesCount }}">{{ $verifiedPropertiesCount }}</p>
                                <p class="text-xs font-semibold lp-text-secondary mt-1">URHP-verified homes</p>
                            </div>
                            <div class="rounded-2xl px-4 py-3.5 border border-white/12" style="background: rgba(6, 33, 38, 0.86);">
                                <p class="text-2xl sm:text-3xl font-black lp-text-primary tabular-nums"
                                    data-count-to="{{ $verifiedLandlordsCount }}">{{ $verifiedLandlordsCount }}</p>
                                <p class="text-xs font-semibold lp-text-secondary mt-1">Active landlords</p>
                            </div>
                            <div class="rounded-2xl px-4 py-3.5 border border-white/12" style="background: rgba(6, 33, 38, 0.86);">
                                <p class="text-2xl sm:text-3xl font-black lp-text-primary tabular-nums"
                                    data-count-to="{{ $studentCount }}">{{ $studentCount }}</p>
                                <p class="text-xs font-semibold lp-text-secondary mt-1">Registered students</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: GPU Border-Beam Live Preview Card -->
                    <div class="lg:col-span-5 hidden sm:block">
                        <div class="lp-stagger-card max-w-md lg:ml-auto" id="lp-tilt-card">
                            <div class="lp-beam-card">
                                <div class="lp-beam-card__inner p-5 space-y-4">
                                    <div class="relative h-52 rounded-2xl overflow-hidden" style="background: #062C30;">
                                        @if ($heroProp && $heroProp->property_image)
                                            <img src="{{ media_url($heroProp->property_image) }}"
                                                alt="{{ $heroProp->title }}"
                                                class="w-full h-full object-cover">
                                        @elseif (file_exists(public_path('images/landing-hero.jpg')))
                                            <img src="{{ asset('images/landing-hero.jpg') }}"
                                                alt="URHP verified off-campus home"
                                                class="w-full h-full object-cover">
                                        @endif
                                        <div class="absolute inset-0"
                                            style="background: linear-gradient(to top, rgba(3, 21, 24, 0.92) 0%, rgba(3, 21, 24, 0.22) 55%, transparent 100%);"></div>

                                        <span class="absolute top-3 right-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold lp-text-primary border border-[#2ED4C7]/50"
                                            style="background: rgba(3, 21, 24, 0.90);">
                                            <svg class="w-3.5 h-3.5 lp-text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <span>URHP Verified</span>
                                        </span>

                                        <div class="absolute bottom-3 left-3.5 right-3.5">
                                            <p class="text-sm font-extrabold lp-text-primary truncate">
                                                {{ $heroProp ? $heroProp->title : 'Verified Off-Campus Residence' }}
                                            </p>
                                            <p class="text-xs lp-text-secondary truncate mt-0.5">
                                                {{ $heroProp ? $heroProp->address : 'Near UiTM Melaka Jasin Campus' }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-3 gap-2.5 text-center">
                                        <div class="rounded-2xl px-3 py-2.5 border border-white/10" style="background: rgba(255, 255, 255, 0.05);">
                                            <p class="text-[11px] font-medium lp-text-muted">Est. per pax</p>
                                            <p class="text-sm font-extrabold lp-text-primary mt-0.5 tabular-nums">{{ $heroPerPax !== null ? 'RM ' . $heroPerPax : 'N/A' }}</p>
                                        </div>
                                        <div class="rounded-2xl px-3 py-2.5 border border-white/10" style="background: rgba(255, 255, 255, 0.05);">
                                            <p class="text-[11px] font-medium lp-text-muted">Bedrooms</p>
                                            <p class="text-sm font-extrabold lp-text-primary mt-0.5 tabular-nums">{{ $heroProp ? $heroProp->room_count : 3 }} Rooms</p>
                                        </div>
                                        <div class="rounded-2xl px-3 py-2.5 border border-[#2ED4C7]/40" style="background: rgba(46, 212, 199, 0.14);">
                                            <p class="text-[11px] font-semibold lp-text-aqua">Vacancies</p>
                                            <p class="text-sm font-extrabold lp-text-primary mt-0.5 tabular-nums">{{ $heroVacancies }} Open</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between gap-3 pt-1 text-xs">
                                        <span class="inline-flex items-center gap-1.5 font-semibold lp-text-secondary">
                                            <svg class="w-4 h-4 lp-text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                            </svg>
                                            <span>e-KYC Verified Landlord</span>
                                        </span>
                                        <a href="{{ route('login') }}" data-page-transition class="font-bold lp-text-accent hover:text-white transition-colors">
                                            Browse all
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Kinetic Marquee Strip -->
        <div class="lp-marquee-wrap py-5 border-y border-white/10 overflow-hidden" style="background: rgba(6, 33, 38, 0.65);">
            <div class="lp-marquee-track items-center gap-10 text-xs font-semibold lp-text-secondary">
                @for ($loopIdx = 0; $loopIdx < 2; $loopIdx++)
                    <div class="flex items-center gap-10 pr-10 shrink-0">
                        <span class="inline-flex items-center gap-2"><svg class="w-4 h-4 lp-text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>URHP Listing Verification</span>
                        <span class="inline-flex items-center gap-2"><svg class="w-4 h-4 lp-text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"/></svg>Live Biometric MyKad e-KYC</span>
                        <span class="inline-flex items-center gap-2"><svg class="w-4 h-4 lp-text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>Weighted Housemate Matching</span>
                        <span class="inline-flex items-center gap-2"><svg class="w-4 h-4 lp-text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>Digital Tenancy Agreements</span>
                        <span class="inline-flex items-center gap-2"><svg class="w-4 h-4 lp-text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>Taman Maju, Merlimau, Serkam &amp; Jasin</span>
                        <span class="inline-flex items-center gap-2"><svg class="w-4 h-4 lp-text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>Single-Gender Privacy Scoping</span>
                    </div>
                @endfor
            </div>
        </div>

        <!-- ================================================================= -->
        <!-- SECTION 2: ASYMMETRICAL DARK BENTO GRID                           -->
        <!-- ================================================================= -->
        <section id="features" data-track-section="features" data-section-stage class="py-20 sm:py-28">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="max-w-2xl space-y-3" data-reveal>
                    <h2 class="text-3xl sm:text-4xl font-black lp-text-primary tracking-tight">
                        Engineered for safer off-campus living
                    </h2>
                    <p class="text-base lp-text-secondary leading-relaxed">
                        Every landlord identity, property document, room slot, and deposit verification is handled inside one unified URHP workflow.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

                    <!-- Bento 1: Biometric e-KYC with FULL-HEIGHT Top-to-Bottom Laser Scan -->
                    <article class="lg:col-span-7 lp-spotlight p-7 sm:p-8 flex flex-col justify-between gap-6" data-reveal data-reveal-delay="1">
                        <div class="space-y-3 max-w-lg">
                            <div class="w-11 h-11 rounded-2xl flex items-center justify-center border border-[#2ED4C7]/35 lp-text-accent"
                                style="background: rgba(46, 212, 199, 0.12);">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-extrabold lp-text-primary">Biometric MyKad e-KYC &amp; URHP Approval</h3>
                            <p class="text-sm lp-text-secondary leading-relaxed">
                                Landlords complete live camera identity checks and submit a recent utility bill before listings are approved for students—eliminating fake rental ads.
                            </p>
                        </div>

                        <!-- Full-Height Scanning Audit Box -->
                        <div class="rounded-2xl p-5 border border-[#2ED4C7]/25 flex flex-col sm:flex-row sm:items-center justify-between gap-4 relative overflow-hidden"
                            style="background: rgba(3, 21, 24, 0.88);">
                            <div class="lp-scan-sweep" aria-hidden="true"></div>
                            <div class="flex items-center gap-3.5 relative z-10">
                                <div class="w-11 h-11 rounded-xl border border-[#2ED4C7]/40 flex items-center justify-center lp-text-accent shrink-0"
                                    style="background: rgba(46, 212, 199, 0.14);">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-extrabold lp-text-primary">Identity &amp; Property Audit</p>
                                    <p class="text-[11px] lp-text-muted mt-0.5">Live liveness check + ownership verification</p>
                                </div>
                            </div>
                            <span class="relative z-10 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold lp-text-accent border border-[#2ED4C7]/40 self-start sm:self-center shrink-0"
                                style="background: rgba(46, 212, 199, 0.14);">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Verified Provider</span>
                            </span>
                        </div>
                    </article>

                    <!-- Bento 2: Smart Housemate Matching -->
                    <article class="lg:col-span-5 lp-spotlight p-7 sm:p-8 flex flex-col justify-between gap-6" data-reveal data-reveal-delay="2">
                        <div class="space-y-3">
                            <div class="w-11 h-11 rounded-2xl flex items-center justify-center border border-[#2ED4C7]/35 lp-text-accent"
                                style="background: rgba(46, 212, 199, 0.12);">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-extrabold lp-text-primary">Smart Housemate Matching</h3>
                            <p class="text-sm lp-text-secondary leading-relaxed">
                                Rank potential roommates by study routine, cleanliness, sleep habits, and budget weights—strictly scoped by student gender.
                            </p>
                        </div>

                        <div class="space-y-2.5">
                            <div class="space-y-1">
                                <div class="flex justify-between text-xs font-semibold">
                                    <span class="lp-text-secondary">Study &amp; Sleep Alignment</span>
                                    <span class="lp-text-accent">High Priority</span>
                                </div>
                                <div class="h-2 rounded-full overflow-hidden" style="background: rgba(255, 255, 255, 0.08);">
                                    <div class="h-full rounded-full w-[88%]" style="background: linear-gradient(90deg, #0FA3A8, #2ED4C7);"></div>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <div class="flex justify-between text-xs font-semibold">
                                    <span class="lp-text-secondary">Cleanliness &amp; Budget Fit</span>
                                    <span class="lp-text-aqua">Weighted</span>
                                </div>
                                <div class="h-2 rounded-full overflow-hidden" style="background: rgba(255, 255, 255, 0.08);">
                                    <div class="h-full rounded-full w-[76%]" style="background: linear-gradient(90deg, #0B6B6E, #82ECE4);"></div>
                                </div>
                            </div>
                        </div>
                    </article>

                    <!-- Bento 3: Messaging & Reporting -->
                    <article class="lg:col-span-5 lp-spotlight p-7 sm:p-8 flex flex-col justify-between gap-5" data-reveal data-reveal-delay="1">
                        <div class="space-y-3">
                            <div class="w-11 h-11 rounded-2xl flex items-center justify-center border border-[#2ED4C7]/35 lp-text-accent"
                                style="background: rgba(46, 212, 199, 0.12);">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-extrabold lp-text-primary">In-App Messaging &amp; URHP Reporting</h3>
                            <p class="text-sm lp-text-secondary leading-relaxed">
                                Message landlords or matched housemates directly without exposing personal numbers, and file confidential incident reports with evidence to URHP anytime.
                            </p>
                        </div>
                    </article>

                    <!-- Bento 4: Digital Tenancy & Deposit Verification -->
                    <article class="lg:col-span-7 lp-spotlight p-7 sm:p-8 flex flex-col justify-between gap-6" data-reveal data-reveal-delay="2">
                        <div class="space-y-3 max-w-xl">
                            <div class="w-11 h-11 rounded-2xl flex items-center justify-center border border-[#2ED4C7]/35 lp-text-accent"
                                style="background: rgba(46, 212, 199, 0.12);">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-extrabold lp-text-primary">Digital Tenancy Agreements &amp; Deposit Verification</h3>
                            <p class="text-sm lp-text-secondary leading-relaxed">
                                Track every tenancy milestone from room application and digital contract signing to deposit verification and room handover.
                            </p>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-center">
                            @foreach (['1. Apply Room', '2. Sign Contract', '3. Verify Deposit', '4. Move In'] as $stage)
                                <div class="rounded-xl px-3 py-2.5 border border-white/10 text-xs font-bold lp-text-primary"
                                    style="background: rgba(3, 21, 24, 0.85);">
                                    {{ $stage }}
                                </div>
                            @endforeach
                        </div>
                    </article>

                </div>
            </div>
        </section>

        <!-- Glowing Section Transition Divider -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lp-divider-beam" data-reveal></div>
        </div>

        <!-- ================================================================= -->
        <!-- SECTION 3: DARK GLASS VERIFIED LISTINGS SHOWCASE                  -->
        <!-- ================================================================= -->
        @if ($featuredProperties->isNotEmpty())
            <section id="listings" data-track-section="listings" data-section-stage class="py-20 sm:py-24">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4" data-reveal>
                        <div class="space-y-2 max-w-2xl">
                            <h2 class="text-3xl sm:text-4xl font-black lp-text-primary tracking-tight">
                                Recently verified accommodations
                            </h2>
                            <p class="text-base lp-text-secondary">
                                Live URHP-approved rental houses around Jasin and Merlimau. Sign in to inspect room slots and apply directly.
                            </p>
                        </div>
                        <a href="{{ route('login') }}" data-page-transition
                            class="lp-btn-glass px-5 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-2 self-start sm:self-auto shrink-0">
                            <span>View Full Directory</span>
                            <svg class="w-4 h-4 lp-text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach ($featuredProperties as $index => $prop)
                            @php
                                $cap = (int) $prop->rooms->whereNull('archived_at')->sum('capacity');
                                $vac = $prop->rooms->whereNull('archived_at')->sum(fn ($r) => $r->vacancies_count);
                                $perPax = $cap > 0 ? (int) round($prop->monthly_rent / $cap) : null;
                            @endphp
                            <a href="{{ route('login') }}" data-page-transition
                                class="group lp-spotlight flex flex-col"
                                data-reveal data-reveal-delay="{{ $index + 1 }}">
                                <div class="relative h-52 overflow-hidden" style="background: #062C30;">
                                    @if ($prop->property_image)
                                        <img src="{{ media_url($prop->property_image) }}"
                                            alt="{{ $prop->title }}"
                                            loading="lazy"
                                            class="lp-media-zoom w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center lp-text-muted text-xs font-semibold">
                                            Verified Property
                                        </div>
                                    @endif
                                    <div class="absolute inset-0"
                                        style="background: linear-gradient(to top, rgba(3, 21, 24, 0.72) 0%, transparent 55%);"></div>
                                    <span class="absolute top-3 right-3 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold lp-text-primary border border-[#2ED4C7]/45"
                                        style="background: rgba(3, 21, 24, 0.90);">
                                        <svg class="w-3 h-3 lp-text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>URHP Verified</span>
                                    </span>
                                </div>

                                <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                                    <div class="space-y-2">
                                        <div class="flex items-baseline justify-between gap-2">
                                            <p class="text-xl font-black lp-text-primary tabular-nums">
                                                RM {{ number_format($prop->monthly_rent, 0) }}<span class="text-xs font-semibold lp-text-muted">/mo</span>
                                            </p>
                                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-lg border border-[#2ED4C7]/30 lp-text-aqua"
                                                style="background: rgba(46, 212, 199, 0.12);">
                                                {{ $prop->room_count }} Bedrooms
                                            </span>
                                        </div>
                                        <div class="flex items-center justify-between gap-2 text-xs font-semibold tabular-nums">
                                            <span class="lp-text-accent">{{ $perPax !== null ? '~RM ' . $perPax . ' per pax' : 'No active rooms' }}</span>
                                            <span class="lp-text-secondary">{{ $vac }} {{ $vac === 1 ? 'vacancy' : 'vacancies' }}</span>
                                        </div>
                                        <h3 class="text-base font-extrabold lp-text-primary group-hover:text-[#2ED4C7] transition-colors line-clamp-1 pt-1">
                                            {{ $prop->title }}
                                        </h3>
                                        <p class="text-xs lp-text-muted line-clamp-1">
                                            {{ $prop->address }}
                                        </p>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- Glowing Section Transition Divider -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lp-divider-beam" data-reveal></div>
        </div>

        <!-- ================================================================= -->
        <!-- SECTION 4: INTERACTIVE HOW IT WORKS                               -->
        <!-- ================================================================= -->
        <section id="how-it-works" data-track-section="how-it-works" data-section-stage class="py-20 sm:py-28">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6" data-reveal>
                    <div class="space-y-2 max-w-xl">
                        <h2 class="text-3xl sm:text-4xl font-black lp-text-primary tracking-tight">
                            How the platform works
                        </h2>
                        <p class="text-base lp-text-secondary">
                            Switch perspectives to see how students, landlords, and URHP administrators operate in one connected system.
                        </p>
                    </div>

                    <div class="inline-flex p-1.5 rounded-2xl border border-white/15 self-start md:self-auto"
                        style="background: rgba(6, 33, 38, 0.90);" role="tablist">
                        <button type="button" role="tab" :aria-selected="activeRole === 'students'"
                            @click="activeRole = 'students'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition-colors cursor-pointer"
                            :class="activeRole === 'students' ? 'bg-[#2ED4C7] text-[#031518]' : 'lp-text-secondary hover:text-white'">
                            For Students
                        </button>
                        <button type="button" role="tab" :aria-selected="activeRole === 'landlords'"
                            @click="activeRole = 'landlords'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition-colors cursor-pointer"
                            :class="activeRole === 'landlords' ? 'bg-[#2ED4C7] text-[#031518]' : 'lp-text-secondary hover:text-white'">
                            For Landlords
                        </button>
                        <button type="button" role="tab" :aria-selected="activeRole === 'admin'"
                            @click="activeRole = 'admin'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition-colors cursor-pointer"
                            :class="activeRole === 'admin' ? 'bg-[#2ED4C7] text-[#031518]' : 'lp-text-secondary hover:text-white'">
                            URHP Admin
                        </button>
                    </div>
                </div>

                <!-- Students -->
                <div x-show="activeRole === 'students'"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="lp-spotlight p-7 space-y-3">
                        <span class="inline-flex w-9 h-9 rounded-xl bg-[#2ED4C7] text-[#031518] text-sm font-black items-center justify-center tabular-nums">1</span>
                        <h3 class="text-base font-extrabold lp-text-primary">Sign in with UiTM email</h3>
                        <p class="text-sm lp-text-secondary leading-relaxed">
                            Log in with your official UiTM student account. The directory automatically scopes listings to eligible single-gender residences.
                        </p>
                    </div>
                    <div class="lp-spotlight p-7 space-y-3">
                        <span class="inline-flex w-9 h-9 rounded-xl bg-[#0FA3A8] text-white text-sm font-black items-center justify-center tabular-nums">2</span>
                        <h3 class="text-base font-extrabold lp-text-primary">Compare homes &amp; housemates</h3>
                        <p class="text-sm lp-text-secondary leading-relaxed">
                            Filter verified houses by budget and campus distance, inspect room capacities, or match with compatible housemates via lifestyle weights.
                        </p>
                    </div>
                    <div class="lp-spotlight p-7 space-y-3">
                        <span class="inline-flex w-9 h-9 rounded-xl border border-[#2ED4C7]/50 lp-text-accent text-sm font-black items-center justify-center tabular-nums" style="background: rgba(46, 212, 199, 0.14);">3</span>
                        <h3 class="text-base font-extrabold lp-text-primary">Apply &amp; confirm your room</h3>
                        <p class="text-sm lp-text-secondary leading-relaxed">
                            Submit a room application, accept your digital tenancy agreement, and upload deposit proof to activate your tenancy.
                        </p>
                    </div>
                </div>

                <!-- Landlords -->
                <div x-show="activeRole === 'landlords'" style="display: none;"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="lp-spotlight p-7 space-y-3">
                        <span class="inline-flex w-9 h-9 rounded-xl bg-[#2ED4C7] text-[#031518] text-sm font-black items-center justify-center tabular-nums">1</span>
                        <h3 class="text-base font-extrabold lp-text-primary">Register &amp; verify identity</h3>
                        <p class="text-sm lp-text-secondary leading-relaxed">
                            Create your landlord account with OTP email confirmation and complete one-time live MyKad biometric verification for student safety.
                        </p>
                    </div>
                    <div class="lp-spotlight p-7 space-y-3">
                        <span class="inline-flex w-9 h-9 rounded-xl bg-[#0FA3A8] text-white text-sm font-black items-center justify-center tabular-nums">2</span>
                        <h3 class="text-base font-extrabold lp-text-primary">Publish houses &amp; room slots</h3>
                        <p class="text-sm lp-text-secondary leading-relaxed">
                            Upload photos, campus distance, room capacities, and a recent utility bill for fast URHP verification and directory publishing.
                        </p>
                    </div>
                    <div class="lp-spotlight p-7 space-y-3">
                        <span class="inline-flex w-9 h-9 rounded-xl border border-[#2ED4C7]/50 lp-text-accent text-sm font-black items-center justify-center tabular-nums" style="background: rgba(46, 212, 199, 0.14);">3</span>
                        <h3 class="text-base font-extrabold lp-text-primary">Approve tenants &amp; verify deposits</h3>
                        <p class="text-sm lp-text-secondary leading-relaxed">
                            Review student applications, issue digital tenancy agreements, and verify deposit transfers for every room handover.
                        </p>
                    </div>
                </div>

                <!-- URHP Admin -->
                <div x-show="activeRole === 'admin'" style="display: none;"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="lp-spotlight p-7 space-y-3">
                        <span class="inline-flex w-9 h-9 rounded-xl bg-[#2ED4C7] text-[#031518] text-sm font-black items-center justify-center tabular-nums">1</span>
                        <h3 class="text-base font-extrabold lp-text-primary">Audit submitted listings</h3>
                        <p class="text-sm lp-text-secondary leading-relaxed">
                            Inspect property documents, photos, and compliance criteria in the Verification Queue before approving listings for students.
                        </p>
                    </div>
                    <div class="lp-spotlight p-7 space-y-3">
                        <span class="inline-flex w-9 h-9 rounded-xl bg-[#0FA3A8] text-white text-sm font-black items-center justify-center tabular-nums">2</span>
                        <h3 class="text-base font-extrabold lp-text-primary">Oversee landlord e-KYC</h3>
                        <p class="text-sm lp-text-secondary leading-relaxed">
                            Review escalated manual identity submissions and maintain account governance across all registered off-campus providers.
                        </p>
                    </div>
                    <div class="lp-spotlight p-7 space-y-3">
                        <span class="inline-flex w-9 h-9 rounded-xl border border-[#2ED4C7]/50 lp-text-accent text-sm font-black items-center justify-center tabular-nums" style="background: rgba(46, 212, 199, 0.14);">3</span>
                        <h3 class="text-base font-extrabold lp-text-primary">Investigate incident reports</h3>
                        <p class="text-sm lp-text-secondary leading-relaxed">
                            Handle confidential student reports with uploaded evidence, track investigation status, and take compliance action when required.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================================================================= -->
        <!-- SECTION 5: CLOSING CTA                                            -->
        <!-- ================================================================= -->
        <section data-section-stage class="pb-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="lp-beam-card">
                    <div class="lp-beam-card__inner p-8 sm:p-12 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                        <div class="space-y-2.5 max-w-2xl">
                            <h2 class="text-2xl sm:text-3xl font-black tracking-tight lp-text-primary">
                                Ready to find your next home near campus?
                            </h2>
                            <p class="text-sm sm:text-base lp-text-secondary leading-relaxed">
                                Sign in as a UiTM student to browse verified rooms and housemates, or register as a landlord to list your property with URHP.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-3 shrink-0">
                            <a href="{{ route('login') }}" data-page-transition class="lp-btn-primary px-6 py-3.5 rounded-2xl text-sm">
                                Sign In
                            </a>
                            <a href="{{ route('register') }}" data-page-transition class="lp-btn-glass px-6 py-3.5 rounded-2xl text-sm font-bold">
                                Register as Landlord
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Official Dark Footer -->
    <footer class="relative z-10 border-t border-white/10" style="background: #020F11;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div class="flex items-center gap-3.5">
                <div class="w-9 h-9 rounded-xl bg-white p-1.5 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/favicon-uitm.png') }}" alt="UiTM Crest" class="w-full h-full object-contain">
                </div>
                <div>
                    <p class="text-sm font-extrabold lp-text-primary">{{ $brandName }}</p>
                    <p class="text-xs lp-text-muted">Unit Residensi &amp; Hospitaliti Pelajar (URHP) — UiTM Melaka Jasin Campus</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-6 text-xs font-semibold lp-text-secondary">
                <a href="{{ route('login') }}" data-page-transition class="hover:text-[#2ED4C7] transition-colors">Sign In</a>
                <a href="{{ route('register') }}" data-page-transition class="hover:text-[#2ED4C7] transition-colors">Landlord Registration</a>
                <button type="button" @click="pdpaModal = true" class="hover:text-[#2ED4C7] transition-colors cursor-pointer">
                    Privacy &amp; PDPA 2010 Notice
                </button>
            </div>
        </div>
    </footer>

    <!-- Privacy & PDPA 2010 (Act 709) Notice Modal -->
    <div x-show="pdpaModal" x-cloak style="display: none;"
        class="fixed inset-0 z-50 flex items-center justify-center bg-[#031518]/80 backdrop-blur-sm p-4 overflow-y-auto"
        role="dialog" aria-modal="true" aria-labelledby="pdpa-modal-title">
        <div @click.away="pdpaModal = false"
            class="card-clay bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-[#C5E4E0] space-y-5 max-h-[90vh] overflow-y-auto text-[#062C30]">
            <div class="flex items-start justify-between gap-4 border-b border-[#D7EAE7] pb-4">
                <div>
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-[#D9FAF6] text-[#0B6B6E] border border-[#C5E4E0]">
                        Personal Data Protection Act 2010 (Act 709)
                    </span>
                    <h2 id="pdpa-modal-title" class="text-lg sm:text-xl font-extrabold text-[#062C30] mt-2">
                        Privacy &amp; PDPA 2010 Notice
                    </h2>
                    <p class="text-xs text-[#4C7175] mt-0.5">
                        Unit Residensi &amp; Hospitaliti Pelajar (URHP) — UiTM Cawangan Melaka Kampus Jasin
                    </p>
                </div>
                <button type="button" @click="pdpaModal = false" aria-label="Close PDPA Notice"
                    class="w-8 h-8 rounded-xl bg-[#EEF8F7] hover:bg-[#D9FAF6] text-[#0B6B6E] flex items-center justify-center font-bold cursor-pointer shrink-0">
                    &times;
                </button>
            </div>

            <div class="space-y-4 text-xs sm:text-sm text-[#24484D] leading-relaxed">
                <div class="p-4 rounded-2xl bg-[#F4FBFB] border border-[#D7EAE7] space-y-1.5">
                    <h3 class="text-xs font-extrabold uppercase tracking-wide text-[#0B6B6E]">1. Data Collected</h3>
                    <p>
                        We collect only personal data necessary for off-campus housing governance: UiTM student identity and institutional email,
                        housemate lifestyle preferences, landlord MyKad and live biometric selfie (for e-KYC verification), utility bills and listing
                        authorization declarations, security deposit payment receipts, and confidential incident report evidence.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-[#F4FBFB] border border-[#D7EAE7] space-y-1.5">
                    <h3 class="text-xs font-extrabold uppercase tracking-wide text-[#0B6B6E]">2. Purpose of Processing</h3>
                    <p>
                        Your data is processed strictly for student accommodation verification, single-gender institutional compliance,
                        housemate compatibility matching, digital tenancy administration, and URHP UiTM Jasin regulatory governance.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-[#F4FBFB] border border-[#D7EAE7] space-y-1.5">
                    <h3 class="text-xs font-extrabold uppercase tracking-wide text-[#0B6B6E]">3. Security &amp; Privacy Safeguards</h3>
                    <p>
                        All traffic is protected via HTTPS encryption, strict role-based access control (RBAC), and authenticated private file streaming
                        with <code class="px-1 py-0.5 rounded bg-white border border-[#D7EAE7] text-[11px]">Cache-Control: no-store</code> and
                        <code class="px-1 py-0.5 rounded bg-white border border-[#D7EAE7] text-[11px]">X-Content-Type-Options: nosniff</code>.
                        Biometric e-KYC uses client-side MediaPipe active liveness verification, and manual e-KYC evidence images are automatically
                        purged from storage immediately upon URHP review completion.
                    </p>
                </div>

                <div class="p-4 rounded-2xl bg-[#F4FBFB] border border-[#D7EAE7] space-y-1.5">
                    <h3 class="text-xs font-extrabold uppercase tracking-wide text-[#0B6B6E]">4. User Rights &amp; Contact</h3>
                    <p>
                        Under the Personal Data Protection Act 2010 (Act 709), you have the right to access and update your profile data via your
                        account settings, or contact Unit Residensi &amp; Hospitaliti Pelajar (URHP), UiTM Cawangan Melaka Kampus Jasin regarding any
                        data privacy or correction inquiries.
                    </p>
                </div>
            </div>

            <div class="pt-3 border-t border-[#D7EAE7] flex justify-end">
                <button type="button" @click="pdpaModal = false"
                    class="px-5 py-2.5 rounded-xl bg-[#0B6B6E] hover:bg-[#062C30] text-white text-xs font-bold transition-colors cursor-pointer">
                    I Understand
                </button>
            </div>
        </div>
    </div>

    <!-- 60fps Motion Engine: Living Constellation Canvas, Section Transitions, Spotlight & Tilt -->
    <script>
        (function () {
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (prefersReduced) return;

            // 1. Living Interactive Constellation & Floating Glow Particles Canvas (Ultra-lightweight 60fps)
            const canvas = document.getElementById('lp-living-canvas');
            if (canvas) {
                const ctx = canvas.getContext('2d', { alpha: true });
                let w = 0, h = 0, dpr = 1;
                let mouse = { x: -9999, y: -9999 };
                const COUNT = window.innerWidth < 768 ? 28 : 54;
                const LINK_DIST = 145;
                const particles = [];

                const resize = () => {
                    dpr = Math.min(window.devicePixelRatio || 1, 1.5);
                    w = window.innerWidth;
                    h = window.innerHeight;
                    canvas.width = Math.floor(w * dpr);
                    canvas.height = Math.floor(h * dpr);
                    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                };
                resize();
                window.addEventListener('resize', resize, { passive: true });
                window.addEventListener('pointermove', (e) => {
                    mouse.x = e.clientX;
                    mouse.y = e.clientY;
                }, { passive: true });
                window.addEventListener('pointerleave', () => {
                    mouse.x = -9999;
                    mouse.y = -9999;
                });

                for (let i = 0; i < COUNT; i++) {
                    const angle = Math.random() * Math.PI * 2;
                    const speed = 0.55 + Math.random() * 0.65;
                    particles.push({
                        x: Math.random() * w,
                        y: Math.random() * h,
                        vx: Math.cos(angle) * speed,
                        vy: Math.sin(angle) * speed,
                        r: Math.random() * 1.6 + 1.2,
                        alpha: Math.random() * 0.45 + 0.40
                    });
                }

                let animId = null;
                const draw = () => {
                    ctx.clearRect(0, 0, w, h);

                    for (let i = 0; i < particles.length; i++) {
                        const p = particles[i];
                        p.x += p.vx;
                        p.y += p.vy;
                        if (p.x < -10) p.x = w + 10;
                        if (p.x > w + 10) p.x = -10;
                        if (p.y < -10) p.y = h + 10;
                        if (p.y > h + 10) p.y = -10;

                        // Draw subtle glowing node
                        ctx.beginPath();
                        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                        ctx.fillStyle = `rgba(46, 212, 199, ${p.alpha})`;
                        ctx.fill();

                        // Connect nearby nodes
                        for (let j = i + 1; j < particles.length; j++) {
                            const q = particles[j];
                            const dx = p.x - q.x;
                            const dy = p.y - q.y;
                            const dist = Math.hypot(dx, dy);
                            if (dist < LINK_DIST) {
                                const lineAlpha = (1 - dist / LINK_DIST) * 0.26;
                                ctx.beginPath();
                                ctx.moveTo(p.x, p.y);
                                ctx.lineTo(q.x, q.y);
                                ctx.strokeStyle = `rgba(130, 236, 228, ${lineAlpha.toFixed(3)})`;
                                ctx.lineWidth = 0.9;
                                ctx.stroke();
                            }
                        }

                        // Subtle magnetic thread to mouse cursor
                        const mdx = p.x - mouse.x;
                        const mdy = p.y - mouse.y;
                        const mDist = Math.hypot(mdx, mdy);
                        if (mDist < 190) {
                            const mAlpha = (1 - mDist / 190) * 0.42;
                            ctx.beginPath();
                            ctx.moveTo(p.x, p.y);
                            ctx.lineTo(mouse.x, mouse.y);
                            ctx.strokeStyle = `rgba(46, 212, 199, ${mAlpha.toFixed(3)})`;
                            ctx.lineWidth = 1.1;
                            ctx.stroke();
                        }
                    }
                    animId = requestAnimationFrame(draw);
                };

                document.addEventListener('visibilitychange', () => {
                    if (document.hidden && animId) {
                        cancelAnimationFrame(animId);
                        animId = null;
                    } else if (!document.hidden && !animId) {
                        animId = requestAnimationFrame(draw);
                    }
                });
                animId = requestAnimationFrame(draw);
            }

            // 2. Smooth rAF Scroll Progress Bar
            const bar = document.getElementById('lp-progress-bar');
            if (bar) {
                let ticking = false;
                const updateBar = () => {
                    const max = document.documentElement.scrollHeight - window.innerHeight;
                    const ratio = max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0;
                    bar.style.transform = `scaleX(${ratio})`;
                    ticking = false;
                };
                window.addEventListener('scroll', () => {
                    if (!ticking) {
                        requestAnimationFrame(updateBar);
                        ticking = true;
                    }
                }, { passive: true });
                updateBar();
            }

            // 3. Section-to-Section Depth-Scale Reveal + Element Stagger + Active Nav Tracking
            const revealTargets = document.querySelectorAll('[data-section-stage], [data-reveal]');
            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                        } else {
                            entry.target.classList.remove('is-visible');
                        }
                    });
                }, { rootMargin: '0px 0px -4% 0px', threshold: 0.02 });
                revealTargets.forEach((el) => io.observe(el));

                // Track active section for navbar underline
                const sections = document.querySelectorAll('[data-track-section]');
                const navObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting && window.Alpine) {
                            const bodyData = Alpine.$data(document.body);
                            if (bodyData) bodyData.activeSection = entry.target.getAttribute('data-track-section');
                        }
                    });
                }, { rootMargin: '-35% 0px -50% 0px', threshold: 0 });
                sections.forEach((sec) => navObserver.observe(sec));
            } else {
                revealTargets.forEach((el) => el.classList.add('is-visible'));
            }

            // 4. Cursor-Tracking Spotlight on Cards
            document.querySelectorAll('.lp-spotlight').forEach((card) => {
                card.addEventListener('pointermove', (e) => {
                    const rect = card.getBoundingClientRect();
                    card.style.setProperty('--mx', `${e.clientX - rect.left}px`);
                    card.style.setProperty('--my', `${e.clientY - rect.top}px`);
                }, { passive: true });
            });

            // 5. Subtle 3D Perspective Tilt on Hero Card
            const tiltCard = document.getElementById('lp-tilt-card');
            if (tiltCard) {
                tiltCard.addEventListener('pointermove', (e) => {
                    const rect = tiltCard.getBoundingClientRect();
                    const x = (e.clientX - rect.left) / rect.width - 0.5;
                    const y = (e.clientY - rect.top) / rect.height - 0.5;
                    tiltCard.style.transform = `perspective(900px) rotateX(${(-y * 6).toFixed(2)}deg) rotateY(${(x * 6).toFixed(2)}deg)`;
                }, { passive: true });
                tiltCard.addEventListener('pointerleave', () => {
                    tiltCard.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg)';
                });
            }

            // 6. Smooth Count-Up for Real Database Metrics
            document.querySelectorAll('[data-count-to]').forEach((el) => {
                const target = parseInt(el.getAttribute('data-count-to') || '0', 10);
                if (!Number.isFinite(target) || target <= 0) return;
                const duration = 2000;
                const start = performance.now();
                el.textContent = '0';
                const tick = (now) => {
                    const progress = Math.min(1, (now - start) / duration);
                    const eased = 1 - Math.pow(1 - progress, 2.2);
                    el.textContent = String(Math.round(target * eased));
                    if (progress < 1) {
                        requestAnimationFrame(tick);
                    } else {
                        el.textContent = String(target);
                    }
                };
                requestAnimationFrame(tick);
            });

            // 7. Smooth Page Transition Curtain to Login / Register
            const curtain = document.getElementById('lp-page-curtain');
            if (curtain) {
                curtain.classList.remove('is-active');
                window.addEventListener('pageshow', () => {
                    curtain.classList.remove('is-active');
                });
                document.querySelectorAll('a[data-page-transition]').forEach((link) => {
                    link.addEventListener('click', (e) => {
                        if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                        e.preventDefault();
                        const href = link.getAttribute('href');
                        curtain.classList.add('is-active');
                        setTimeout(() => { window.location.href = href; }, 220);
                    });
                });
            }
        })();
    </script>
</body>

</html>
