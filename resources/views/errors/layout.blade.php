<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $brandName = config('app.name');
        $brandName = (!$brandName || $brandName === 'Laravel') ? 'UiTM NR Housing' : $brandName;
    @endphp
    <title>@yield('code') &mdash; @yield('title') | {{ $brandName }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-uitm.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-[var(--to-ink)] antialiased min-h-screen bg-[var(--to-canvas)] relative flex flex-col justify-center items-center px-4 py-12">
    <div class="fixed inset-0 -z-10 pointer-events-none overflow-hidden"
        style="background: linear-gradient(180deg, #D9FAF6 0%, #EEF8F7 50%, #E2F4F2 100%);">
    </div>

    <div class="w-full max-w-md text-center space-y-6">
        <a href="{{ url('/') }}" class="inline-flex flex-col items-center gap-2">
            <img src="{{ asset('images/uitm-logo.png') }}" alt="UiTM Logo" class="h-14 w-auto object-contain">
            <span class="text-xs font-extrabold text-[var(--to-deepest)] tracking-tight">
                {{ config('app.name', 'UiTM NR Housing') }}
            </span>
        </a>

        <div class="card-clay p-7 sm:p-8 space-y-4">
            <div class="inline-flex items-center justify-center px-3.5 py-1 rounded-full bg-[var(--to-ice)] border border-[var(--to-border-strong)] text-xs font-extrabold text-[var(--to-deep)] tabular-nums">
                Error @yield('code')
            </div>

            <div class="space-y-2">
                <h1 class="text-2xl font-extrabold text-[var(--to-deepest)] tracking-tight">
                    @yield('title')
                </h1>
                <p class="text-xs sm:text-sm text-[var(--to-ink-muted)] leading-relaxed">
                    @yield('message')
                </p>
            </div>

            <div class="pt-3 flex flex-col sm:flex-row items-center justify-center gap-2.5">
                <a href="{{ url('/') }}"
                    class="btn-clay-primary w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Return to Home</span>
                </a>
                <button type="button" onclick="window.history.back()"
                    class="btn-clay-soft w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-bold cursor-pointer">
                    Go Back
                </button>
            </div>
        </div>

        <p class="text-[11px] text-[var(--to-ink-muted)] font-medium">
            UiTM Non-Resident Housing &mdash; UiTM Melaka Jasin Campus
        </p>
    </div>
</body>

</html>
