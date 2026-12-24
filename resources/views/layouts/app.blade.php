<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Google Maps JavaScript API with Places Library -->
        @php
            $googleMapsApiKey = config('services.google.maps_key') ?: env('GOOGLE_MAPS_API_KEY');
        @endphp
        <script>
            window.googleMapsAuthFailed = false;
            window.gm_authFailure = function() {
                console.error("Google Maps JavaScript API authentication failed. Verify API key, activation, and billing on Google Cloud Console.");
                window.googleMapsAuthFailed = true;
                window.dispatchEvent(new CustomEvent('google-maps-auth-failed'));
                if (typeof window.handleGoogleMapsAuthFailure === 'function') {
                    window.handleGoogleMapsAuthFailure();
                }
            };
        </script>
        @if(!empty($googleMapsApiKey))
            <script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&libraries=places"></script>
        @else
            <script>
                // Fallback trigger if no Google Maps API key configured
                window.addEventListener('DOMContentLoaded', () => {
                    window.gm_authFailure();
                });
            </script>
        @endif
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 print:bg-white print:min-h-0">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow print:hidden">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- Global Fullscreen Blur Loading Overlay -->
        <x-global-loader />
    </body>
</html>
