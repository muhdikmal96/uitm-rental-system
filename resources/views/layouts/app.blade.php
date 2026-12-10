<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php
            $pageTitle = match (true) {
                request()->routeIs('properties.directory', 'student.directory') => 'Find Houses',
                request()->routeIs('housemates.*') => 'Housemates',
                request()->routeIs('student.accommodation*') => 'Accommodation',
                request()->routeIs('landlord.properties.create') => 'Register Property',
                request()->routeIs('landlord.properties.edit') => 'Edit Property',
                request()->routeIs('landlord.applications') => 'Rental Applications',
                request()->routeIs('landlord.properties*') => 'Properties',
                request()->routeIs('landlord.ekyc*') => 'Identity Verification',
                request()->routeIs('admin.dashboard') => 'Admin Dashboard',
                request()->routeIs('admin.properties') => 'Verification Queue',
                request()->routeIs('admin.properties.all') => 'All Properties',
                request()->routeIs('admin.landlords*') => 'Registered Landlords',
                request()->routeIs('admin.landlord-reports*') => 'Landlord Reports',
                request()->routeIs('admin.reports*') => 'Governance Reports',
                request()->routeIs('landlord-reports.create') => 'Report Landlord',
                request()->routeIs('landlord-reports*') => 'Landlord Reports',
                request()->routeIs('chat.*') => 'Messages',
                request()->routeIs('notifications.*') => 'Notifications',
                request()->routeIs('profile.*') => 'Account Profile',
                request()->routeIs('rental.contract*') => 'Tenancy Agreement',
                default => null,
            };
            $brandName = config('app.name');
            $brandName = (!$brandName || $brandName === 'Laravel') ? 'UiTM NR Housing' : $brandName;
        @endphp
        <title>{{ $pageTitle ? $pageTitle . ' — ' : '' }}{{ $brandName }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/favicon-uitm.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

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
    <body class="font-sans text-[var(--to-ink)] antialiased selection:bg-[var(--to-primary)] selection:text-white">
        <div x-data="{
                sidebarCollapsed: localStorage.getItem('uitm_sidebar_collapsed') === 'true',
                toggleSidebar() {
                    this.sidebarCollapsed = !this.sidebarCollapsed;
                    localStorage.setItem('uitm_sidebar_collapsed', this.sidebarCollapsed);
                }
            }"
            class="min-h-screen bg-[var(--to-canvas)] relative print:bg-white print:min-h-0">
            <!-- Subtle Ice-Mint Top Atmospheric Wash (Non-White Canvas) -->
            <div class="fixed inset-x-0 top-0 h-80 -z-10 pointer-events-none print:hidden"
                style="background: linear-gradient(180deg, rgba(217, 250, 246, 0.72) 0%, rgba(238, 248, 247, 0) 100%);">
            </div>

            <!-- Structured SaaS Sidebar + Top Utility Navigation -->
            @include('layouts.navigation')

            <!-- Main Content Column (Offset for Desktop Sidebar) -->
            <div :class="sidebarCollapsed ? 'lg:pl-20' : 'lg:pl-64'"
                class="w-full min-w-0 lg:transition-[padding] lg:duration-300 lg:ease-out flex flex-col min-h-[calc(100vh-4rem)] print:pl-0">
                <!-- Optional Page Heading Slot -->
                @isset($header)
                    <header class="bg-white/90 border-b border-[var(--to-border)] print:hidden">
                        <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="flex-1 w-full min-w-0 overflow-x-clip">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <!-- Global Fullscreen Blur Loading Overlay -->
        <x-global-loader />

        <!-- Global Standardized Floating Toast Notifications (Admin / Landlord / Student) -->
        @php
            $globalToasts = [];
            if (session('success')) {
                $globalToasts[] = ['type' => 'success', 'text' => session('success')];
            }
            if (session('status') && session('status') !== session('success') && !in_array(session('status'), ['profile-updated', 'password-updated', 'verification-link-sent'], true)) {
                $globalToasts[] = ['type' => 'success', 'text' => session('status')];
            }
            if (session('info')) {
                $globalToasts[] = ['type' => 'info', 'text' => session('info')];
            }
            if (session('error')) {
                $globalToasts[] = ['type' => 'error', 'text' => session('error')];
            }
        @endphp
        @if(!empty($globalToasts))
            <div class="fixed top-20 right-5 z-[80] flex flex-col gap-2.5 max-w-sm w-[calc(100%-2.5rem)] pointer-events-none print:hidden">
                @foreach($globalToasts as $toast)
                    <div x-data="{ show: true }"
                        x-init="setTimeout(() => show = false, 4000)"
                        x-show="show"
                        x-transition:enter="transition ease-out duration-250"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-2"
                        class="pointer-events-auto p-4 rounded-2xl shadow-2xl flex items-start gap-3 {{ $toast['type'] === 'error' ? 'bg-rose-950 text-white border border-rose-400/30' : 'bg-[#062C30] text-white border border-[var(--to-aqua)]/30' }}">
                        @if($toast['type'] === 'error')
                            <span class="w-5 h-5 rounded-full bg-rose-500/25 text-rose-300 flex items-center justify-center shrink-0 mt-0.5 text-xs font-extrabold">!</span>
                        @else
                            <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-300 flex items-center justify-center shrink-0 mt-0.5 text-xs font-extrabold">✓</span>
                        @endif
                        <p class="text-xs font-semibold leading-relaxed flex-1">{{ $toast['text'] }}</p>
                        <button type="button" @click="show = false" class="text-white/60 hover:text-white text-sm font-bold leading-none cursor-pointer">&times;</button>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Global In-App Confirmation Modal (Replaces native browser confirm() across all pages) -->
        <div id="global-confirm-modal"
            class="hidden fixed inset-0 z-[75] flex items-center justify-center p-4 bg-[#062C30]/55 backdrop-blur-md opacity-0 transition-opacity duration-200"
            role="dialog" aria-modal="true" aria-labelledby="global-confirm-title"
            onclick="if (event.target === this) window.closeConfirmDialog()">
            <div id="global-confirm-panel"
                class="card-clay relative w-full max-w-[400px] rounded-[1.75rem] overflow-hidden shadow-2xl transform scale-95 opacity-0 transition-all duration-200 ease-out">
                <!-- Subtle Tone-Matched Atmospheric Top Wash -->
                <div id="global-confirm-wash" class="pointer-events-none absolute inset-x-0 top-0 h-28"></div>

                <!-- Floating Close Button -->
                <button type="button" onclick="window.closeConfirmDialog()" aria-label="Close modal"
                    class="absolute top-4 right-4 z-10 w-8 h-8 rounded-full bg-white/80 hover:bg-[var(--to-well)] border border-[var(--to-border)]/70 text-[var(--to-ink-muted)] hover:text-[var(--to-deepest)] flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="relative px-7 pt-8 pb-7 text-center">
                    <!-- Centered Tinted Squircle Icon Badge -->
                    <div id="global-confirm-badge"
                        class="mx-auto mb-4 w-14 h-14 rounded-2xl border flex items-center justify-center">
                        <span id="global-confirm-icon" class="shrink-0"></span>
                    </div>

                    <!-- Title & Message -->
                    <h3 id="global-confirm-title" class="text-lg font-extrabold tracking-tight text-[var(--to-ink)]">
                        Confirm Action
                    </h3>
                    <p id="global-confirm-message" class="mt-2 text-[13px] text-[var(--to-ink-secondary)] leading-relaxed"></p>

                    <!-- 50/50 Split Tactile Action Buttons -->
                    <div class="mt-6 grid grid-cols-2 gap-3">
                        <button type="button" onclick="window.closeConfirmDialog()"
                            class="btn-clay-soft py-2.5 px-4 rounded-xl text-xs font-bold text-[var(--to-ink-secondary)] cursor-pointer">
                            Cancel
                        </button>
                        <button type="button" id="global-confirm-submit"
                            class="py-2.5 px-4 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer">
                            Confirm
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Global In-App Media & Document Preview Modal -->
        <div id="global-media-modal"
            class="hidden fixed inset-0 z-[85] flex items-center justify-center p-3 sm:p-6 bg-[#062C30]/85 backdrop-blur-md opacity-0 transition-opacity duration-200 print:hidden"
            role="dialog" aria-modal="true" aria-labelledby="global-media-title"
            onclick="if (event.target === this) window.closeMediaModal()">
            <div id="global-media-panel"
                class="relative w-full max-w-5xl bg-[#072b30] border border-[var(--to-aqua)]/25 rounded-3xl shadow-2xl overflow-hidden transform scale-95 opacity-0 transition-all duration-200 ease-out flex flex-col max-h-[92vh]">
                <div class="px-5 py-3.5 bg-[#062328] border-b border-white/10 flex items-center justify-between gap-4 shrink-0">
                    <h3 id="global-media-title" class="text-xs sm:text-sm font-extrabold text-white tracking-tight truncate">
                        Document Preview
                    </h3>
                    <button type="button" onclick="window.closeMediaModal()" aria-label="Close preview"
                        class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg font-bold leading-none transition-colors cursor-pointer shrink-0">
                        &times;
                    </button>
                </div>

                <div class="relative p-3 sm:p-5 flex items-center justify-center overflow-auto min-h-[260px]">
                    <div id="global-media-loading" class="hidden flex-col items-center gap-2 text-[var(--to-ice)] text-xs font-semibold">
                        <div class="w-8 h-8 rounded-full border-3 border-white/20 border-t-[var(--to-bright)] animate-spin"></div>
                        <span>Loading preview...</span>
                    </div>
                    <img id="global-media-img" src="" alt="Preview"
                        class="hidden max-w-full max-h-[78vh] rounded-2xl object-contain shadow-xl">
                    <video id="global-media-video" src="" controls playsinline
                        class="hidden max-w-full max-h-[78vh] rounded-2xl bg-black shadow-xl"></video>
                    <iframe id="global-media-frame" src="" title="Document preview"
                        class="hidden w-full h-[78vh] rounded-2xl bg-white border border-white/10"></iframe>
                </div>
            </div>
        </div>

        <script>
            (function () {
                const modal = document.getElementById('global-media-modal');
                const panel = document.getElementById('global-media-panel');
                const titleEl = document.getElementById('global-media-title');
                const loadingEl = document.getElementById('global-media-loading');
                const imgEl = document.getElementById('global-media-img');
                const videoEl = document.getElementById('global-media-video');
                const frameEl = document.getElementById('global-media-frame');

                function resetMediaView() {
                    if (loadingEl) { loadingEl.classList.add('hidden'); loadingEl.classList.remove('flex'); }
                    if (imgEl) { imgEl.classList.add('hidden'); imgEl.src = ''; }
                    if (videoEl) { videoEl.pause(); videoEl.classList.add('hidden'); videoEl.src = ''; }
                    if (frameEl) { frameEl.classList.add('hidden'); frameEl.src = ''; }
                }

                window.openMediaModal = async function (url, title = 'Document Preview', type = 'auto') {
                    if (!modal || !panel || !url) return;
                    resetMediaView();
                    if (titleEl) titleEl.textContent = title || 'Document Preview';

                    modal.classList.remove('hidden');
                    requestAnimationFrame(() => {
                        modal.classList.remove('opacity-0');
                        panel.classList.remove('scale-95', 'opacity-0');
                    });

                    const cleanPath = String(url).split('?')[0].toLowerCase();
                    let resolvedType = type;

                    if (resolvedType === 'auto') {
                        if (String(url).startsWith('blob:') || /\.(jpg|jpeg|png|gif|webp|svg)$/.test(cleanPath)) {
                            resolvedType = 'image';
                        } else if (/\.(mp4|webm|mov|ogg)$/.test(cleanPath)) {
                            resolvedType = 'video';
                        } else if (cleanPath.endsWith('.pdf')) {
                            resolvedType = 'iframe';
                        } else {
                            if (loadingEl) { loadingEl.classList.remove('hidden'); loadingEl.classList.add('flex'); }
                            try {
                                const res = await fetch(url, { method: 'HEAD', credentials: 'same-origin' });
                                const contentType = (res.headers.get('content-type') || '').toLowerCase();
                                if (contentType.startsWith('image/')) {
                                    resolvedType = 'image';
                                } else if (contentType.startsWith('video/')) {
                                    resolvedType = 'video';
                                } else {
                                    resolvedType = 'iframe';
                                }
                            } catch (_) {
                                resolvedType = 'iframe';
                            }
                            if (loadingEl) { loadingEl.classList.add('hidden'); loadingEl.classList.remove('flex'); }
                        }
                    }

                    if (modal.classList.contains('hidden')) return;

                    if (resolvedType === 'image' && imgEl) {
                        imgEl.src = url;
                        imgEl.classList.remove('hidden');
                    } else if (resolvedType === 'video' && videoEl) {
                        videoEl.src = url;
                        videoEl.classList.remove('hidden');
                    } else if (frameEl) {
                        frameEl.src = url;
                        frameEl.classList.remove('hidden');
                    }
                };

                window.closeMediaModal = function () {
                    if (!modal || !panel || modal.classList.contains('hidden')) return;
                    modal.classList.add('opacity-0');
                    panel.classList.add('scale-95', 'opacity-0');
                    setTimeout(() => {
                        modal.classList.add('hidden');
                        resetMediaView();
                    }, 180);
                };

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                        window.closeMediaModal();
                    }
                });
            })();
        </script>

        <script>
            (function () {
                let pendingAction = null;

                function escapeHtml(str) {
                    return String(str)
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;');
                }

                function formatConfirmMessage(msg) {
                    const escaped = escapeHtml(msg || '');
                    return escaped.replace(/'([^']+)'/g, '<span class="font-bold text-[var(--to-ink)]">$1</span>');
                }

                window.openConfirmDialog = function ({ title = 'Confirm Action', message = '', confirmText = 'Confirm', tone = 'emerald', onConfirm } = {}) {
                    pendingAction = onConfirm || null;

                    const modal = document.getElementById('global-confirm-modal');
                    const panel = document.getElementById('global-confirm-panel');
                    const washEl = document.getElementById('global-confirm-wash');
                    const badgeEl = document.getElementById('global-confirm-badge');
                    const iconEl = document.getElementById('global-confirm-icon');
                    const titleEl = document.getElementById('global-confirm-title');
                    const messageEl = document.getElementById('global-confirm-message');
                    const submitBtn = document.getElementById('global-confirm-submit');

                    if (!modal || !panel) return;

                    titleEl.textContent = title;
                    messageEl.innerHTML = formatConfirmMessage(message);
                    submitBtn.textContent = confirmText;

                    const lowerTitle = String(title).toLowerCase();

                    if (tone === 'rose') {
                        washEl.style.background = 'linear-gradient(180deg, rgba(255, 228, 230, 0.70) 0%, rgba(255, 255, 255, 0) 100%)';
                        badgeEl.className = 'mx-auto mb-4 w-14 h-14 rounded-2xl bg-gradient-to-br from-rose-50 to-rose-100 border border-rose-200/90 text-rose-600 flex items-center justify-center shadow-[inset_0_1px_0_rgba(255,255,255,0.9),0_10px_20px_-10px_rgba(225,29,72,0.42)]';
                        iconEl.innerHTML = '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>';
                        submitBtn.className = 'btn-clay-rose py-2.5 px-4 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer';
                    } else if (tone === 'amber') {
                        washEl.style.background = 'linear-gradient(180deg, rgba(254, 243, 199, 0.65) 0%, rgba(255, 255, 255, 0) 100%)';
                        badgeEl.className = 'mx-auto mb-4 w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-50 to-amber-100 border border-amber-200/90 text-amber-600 flex items-center justify-center shadow-[inset_0_1px_0_rgba(255,255,255,0.9),0_10px_20px_-10px_rgba(217,119,6,0.45)]';
                        iconEl.innerHTML = lowerTitle.includes('archive')
                            ? '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>'
                            : '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>';
                        submitBtn.className = 'btn-clay-amber py-2.5 px-4 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer';
                    } else {
                        washEl.style.background = 'linear-gradient(180deg, rgba(209, 250, 229, 0.65) 0%, rgba(255, 255, 255, 0) 100%)';
                        badgeEl.className = 'mx-auto mb-4 w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100 border border-emerald-200/90 text-emerald-600 flex items-center justify-center shadow-[inset_0_1px_0_rgba(255,255,255,0.9),0_10px_20px_-10px_rgba(5,150,105,0.42)]';
                        iconEl.innerHTML = lowerTitle.includes('restore')
                            ? '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>'
                            : '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
                        submitBtn.className = 'btn-clay-emerald py-2.5 px-4 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 cursor-pointer';
                    }

                    submitBtn.onclick = function () {
                        const action = pendingAction;
                        window.closeConfirmDialog();
                        if (typeof window.showGlobalLoader === 'function') {
                            window.showGlobalLoader('Processing...', 'Please wait a moment');
                        }
                        if (typeof action === 'function') action();
                    };

                    modal.classList.remove('hidden');
                    requestAnimationFrame(() => {
                        modal.classList.remove('opacity-0');
                        panel.classList.remove('scale-95', 'opacity-0');
                        panel.classList.add('scale-100', 'opacity-100');
                    });
                };

                window.closeConfirmDialog = function () {
                    pendingAction = null;
                    const modal = document.getElementById('global-confirm-modal');
                    const panel = document.getElementById('global-confirm-panel');
                    if (!modal || !panel) return;
                    modal.classList.add('opacity-0');
                    panel.classList.add('scale-95', 'opacity-0');
                    panel.classList.remove('scale-100', 'opacity-100');
                    setTimeout(() => {
                        modal.classList.add('hidden');
                    }, 180);
                };

                document.addEventListener('keydown', function (e) {
                    const modal = document.getElementById('global-confirm-modal');
                    if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                        window.closeConfirmDialog();
                    }
                });

                document.addEventListener('submit', function (e) {
                    const form = e.target;
                    if (!form || !form.matches || !form.matches('form[data-confirm]')) return;
                    if (form.dataset.confirmed === 'true') return;
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    window.openConfirmDialog({
                        title: form.dataset.confirmTitle || 'Confirm Action',
                        message: form.dataset.confirm,
                        confirmText: form.dataset.confirmText || 'Confirm',
                        tone: form.dataset.confirmTone || 'emerald',
                        onConfirm: () => {
                            form.dataset.confirmed = 'true';
                            form.submit();
                        }
                    });
                }, true);
            })();
        </script>

        <!-- Global In-App Toast Notifications (Replaces native browser alert()) -->
        <div id="global-toast-stack"
            class="fixed bottom-5 right-5 z-[110] flex flex-col gap-2.5 max-w-sm w-[calc(100vw-2.5rem)] pointer-events-none print:hidden"
            aria-live="polite" aria-atomic="true">
        </div>
        <script>
            (function () {
                const TONE_STYLES = {
                    success: {
                        wrap: 'bg-emerald-50/95 border-emerald-200 text-emerald-950',
                        iconWrap: 'bg-emerald-100 text-emerald-700 border-emerald-200',
                        icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>'
                    },
                    error: {
                        wrap: 'bg-rose-50/95 border-rose-200 text-rose-950',
                        iconWrap: 'bg-rose-100 text-rose-700 border-rose-200',
                        icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v2m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.65 18.5h16.7a1 1 0 00.86-1.64l-7.5-13a1 1 0 00-1.72 0z"/>'
                    },
                    warning: {
                        wrap: 'bg-amber-50/95 border-amber-200 text-amber-950',
                        iconWrap: 'bg-amber-100 text-amber-700 border-amber-200',
                        icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>'
                    },
                    info: {
                        wrap: 'bg-white/95 border-[var(--to-border-strong)] text-[var(--to-deepest)]',
                        iconWrap: 'bg-[var(--to-ice)] text-[var(--to-deep)] border-[var(--to-border-strong)]',
                        icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>'
                    }
                };

                window.showToast = function (message, type = 'info', duration = 4200) {
                    const stack = document.getElementById('global-toast-stack');
                    if (!stack) return;
                    const style = TONE_STYLES[type] || TONE_STYLES.info;

                    const toast = document.createElement('div');
                    toast.className = `pointer-events-auto flex items-start gap-3 p-3.5 rounded-2xl border shadow-lg backdrop-blur-md transition-all duration-200 translate-y-2 opacity-0 ${style.wrap}`;

                    const iconBox = document.createElement('div');
                    iconBox.className = `w-8 h-8 rounded-xl border flex items-center justify-center shrink-0 ${style.iconWrap}`;
                    iconBox.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">${style.icon}</svg>`;

                    const textEl = document.createElement('p');
                    textEl.className = 'text-xs font-semibold leading-relaxed flex-1 pt-1';
                    textEl.textContent = String(message ?? '');

                    const closeBtn = document.createElement('button');
                    closeBtn.type = 'button';
                    closeBtn.setAttribute('aria-label', 'Dismiss notification');
                    closeBtn.className = 'text-current/55 hover:text-current p-1 rounded-lg transition-colors cursor-pointer shrink-0';
                    closeBtn.innerHTML = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/></svg>';

                    const dismiss = () => {
                        toast.classList.add('translate-y-2', 'opacity-0');
                        setTimeout(() => toast.remove(), 200);
                    };
                    closeBtn.onclick = dismiss;

                    toast.appendChild(iconBox);
                    toast.appendChild(textEl);
                    toast.appendChild(closeBtn);
                    stack.appendChild(toast);

                    requestAnimationFrame(() => {
                        toast.classList.remove('translate-y-2', 'opacity-0');
                    });

                    if (duration > 0) {
                        setTimeout(dismiss, duration);
                    }
                };
            })();
        </script>
    </body>
</html>
