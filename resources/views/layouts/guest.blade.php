<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $guestTitle = match (true) {
            request()->routeIs('login') => 'Sign In',
            request()->routeIs('register') => 'Register',
            request()->routeIs('password.request') => 'Forgot Password',
            request()->routeIs('password.reset') => 'Reset Password',
            request()->routeIs('otp.*') => 'Verify Email',
            request()->routeIs('student.gender*') => 'Confirm Gender',
            default => null,
        };
        $brandName = config('app.name');
        $brandName = (!$brandName || $brandName === 'Laravel') ? 'UiTM NR Housing' : $brandName;
    @endphp
    <title>{{ $guestTitle ? $guestTitle . ' — ' : '' }}{{ $brandName }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-uitm.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-[var(--to-ink)] antialiased min-h-screen bg-[var(--to-canvas)] relative selection:bg-[var(--to-primary)] selection:text-white">

    <!-- Fixed Teal Ocean Atmospheric Background with Subtle Ambient Glow -->
    <div class="fixed inset-0 -z-10 pointer-events-none overflow-hidden"
        style="background: linear-gradient(180deg, #D9FAF6 0%, #EEF8F7 50%, #E2F4F2 100%);">
        <div class="ambient-float absolute -top-24 -left-24 w-[28rem] h-[28rem] rounded-full blur-3xl opacity-55"
            style="background: radial-gradient(circle, rgba(130, 236, 228, 0.72) 0%, rgba(46, 212, 199, 0.18) 55%, transparent 75%);"></div>
        <div class="ambient-float-delayed absolute -bottom-28 -right-24 w-[30rem] h-[30rem] rounded-full blur-3xl opacity-45"
            style="background: radial-gradient(circle, rgba(15, 163, 168, 0.42) 0%, rgba(11, 107, 110, 0.12) 55%, transparent 75%);"></div>
    </div>

    <!-- Centered Content Wrapper -->
    <div class="min-h-screen flex flex-col justify-center items-center py-10 px-4 sm:px-6 relative z-10">

        <!-- Brand Crest Header -->
        <div class="mb-6 text-center">
            <a href="{{ url('/') }}" class="inline-flex flex-col items-center gap-2.5 group">
                <img src="{{ asset('images/uitm-logo.png') }}" alt="UiTM Logo"
                    class="h-16 sm:h-20 w-auto object-contain transition-transform duration-200 group-hover:scale-105">
                <span class="text-xs font-extrabold text-[var(--to-deepest)] tracking-tight">
                    NR Accommodation Portal
                </span>
            </a>
        </div>

        <!-- Tactile Clay Central Card Container -->
        <div class="w-full max-w-[440px]">
            <div class="card-clay animate-enter relative p-6 sm:p-8">
                <!-- Icon-Only Back Button -->
                <button type="button"
                    onclick="(function(){ var home='{{ url('/') }}'; try { if (document.referrer) { var ref=new URL(document.referrer); if (ref.origin===window.location.origin && ref.pathname!==window.location.pathname && window.history.length>1) { window.history.back(); setTimeout(function(){ window.location.href=home; }, 350); return; } } } catch(e) {} window.location.href=home; })()"
                    aria-label="Back"
                    title="Back"
                    class="btn-clay-soft absolute top-5 left-5 z-20 cursor-pointer w-9 h-9 rounded-full inline-flex items-center justify-center text-[var(--to-deepest)] group">
                    <svg class="w-4 h-4 text-[var(--to-deep)] pointer-events-none transition-transform duration-150 group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                {{ $slot }}
            </div>

            <!-- Footer Copyright & Info -->
            <div class="text-center mt-4 text-xs text-[var(--to-ink-muted)] font-medium">
                Unit Residensi &amp; Hospitaliti Pelajar (URHP) &mdash; UiTM Melaka Jasin Campus
            </div>

            @stack('after-footer')
        </div>

    </div>

    <!-- Global Fullscreen Blur Loading Overlay -->
    <x-global-loader />

</body>

</html>
