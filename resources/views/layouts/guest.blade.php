<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'NR Accommodation Portal') }} — UiTM Jasin</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-slate-800 antialiased min-h-screen bg-slate-100 relative overflow-x-hidden selection:bg-purple-700 selection:text-white">

    <!-- Fixed Viewport Background Gradient & Ambient UiTM Glow Orbs (Never cuts off on scroll) -->
    <div class="fixed inset-0 bg-gradient-to-br from-slate-100 via-purple-50/50 to-indigo-100/60 -z-10 pointer-events-none">
        <div class="absolute -top-40 -left-40 w-[460px] h-[460px] bg-purple-400/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -right-40 w-[460px] h-[460px] bg-indigo-400/20 rounded-full blur-3xl"></div>
    </div>

    <!-- Centered Content Wrapper with Natural Top/Bottom Scroll Margin -->
    <div class="min-h-screen flex flex-col justify-center items-center py-12 px-4 sm:px-6 relative z-10">
        
        <!-- Brand Crest Header -->
        <div class="mb-5 text-center">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 group">
                <img src="{{ asset('images/uitm-logo.png') }}" alt="UiTM Logo" class="h-11 object-contain drop-shadow-xs transition group-hover:scale-105">
            </a>
        </div>

        <!-- Glassmorphic Central Card Container -->
        <div class="w-full max-w-[440px]">
            <div class="bg-white/90 backdrop-blur-xl border border-white/80 shadow-2xl shadow-purple-950/10 rounded-3xl p-6 sm:p-8 transition-all">
                {{ $slot }}
            </div>

            <!-- Footer Copyright & Info -->
            <div class="text-center mt-6 text-[11px] text-slate-400 font-medium">
                Non-Resident &amp; Housing Placement Unit (URHP) &bull; UiTM Melaka Jasin Campus
            </div>
        </div>

    </div>

    <!-- Global Fullscreen Blur Loading Overlay -->
    <x-global-loader />

</body>

</html>
