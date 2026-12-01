<div x-data="{ open: false }" @keydown.escape.window="open = false" class="print:hidden">
    <!-- Desktop Fixed SaaS Sidebar (Deepest Ocean #062C30) -->
    <aside aria-label="Primary Sidebar"
        class="hidden lg:flex lg:fixed lg:inset-y-0 lg:left-0 lg:z-40 lg:w-64 lg:flex-col bg-[var(--to-deepest)] text-white border-r border-white/10 shadow-xl shadow-[#062C30]/20">
        <!-- Official Branding Header -->
        <div class="h-16 px-5 flex items-center gap-3 border-b border-white/10 shrink-0">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group min-w-0">
                <div class="w-9 h-9 rounded-xl bg-white/95 p-1 flex items-center justify-center shrink-0 shadow-sm transition-transform duration-200 group-hover:scale-105">
                    <img src="{{ asset('images/uitm-logo.png') }}" alt="UiTM Logo" class="h-7 w-auto object-contain">
                </div>
                <div class="min-w-0">
                    <span class="text-xs font-extrabold text-white block leading-tight truncate">
                        NR Accommodation
                    </span>
                    <span class="text-[11px] text-[var(--to-aqua)] font-medium block truncate mt-0.5">
                        UiTM Melaka Jasin
                    </span>
                </div>
            </a>
        </div>

        <!-- Role-Based Navigation Menu -->
        <nav class="flex-1 overflow-y-auto px-3.5 py-5 space-y-6">
            <div class="space-y-1">
                <p class="px-3 text-[11px] font-semibold text-[var(--to-aqua)]/75 mb-2">
                    Workspace
                </p>

                @if (Auth::user()->role === 'admin')
                    @php
                        $adminLinks = [
                            ['route' => 'admin.properties', 'match' => 'admin.properties', 'label' => 'Verification Queue', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                            ['route' => 'admin.properties.all', 'match' => 'admin.properties.all', 'label' => 'All Properties', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                            ['route' => 'admin.landlords', 'match' => 'admin.landlords', 'label' => 'Landlords', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                            ['route' => 'admin.landlord-reports.index', 'match' => 'admin.landlord-reports*', 'label' => 'Landlord Reports', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
                        ];
                    @endphp
                    @foreach ($adminLinks as $item)
                        @php $isActive = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}"
                            class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-colors duration-150 {{ $isActive ? 'bg-[var(--to-deep)] text-white shadow-inner shadow-black/20' : 'text-[var(--to-ice)]/80 hover:bg-white/10 hover:text-white' }}">
                            @if ($isActive)
                                <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-[var(--to-bright)]" aria-hidden="true"></span>
                            @endif
                            <svg class="w-4 h-4 shrink-0 {{ $isActive ? 'text-[var(--to-bright)]' : 'text-[var(--to-aqua)]/75' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}" />
                            </svg>
                            <span class="truncate">{{ __($item['label']) }}</span>
                        </a>
                    @endforeach
                @elseif (Auth::user()->role === 'landlord')
                    @php
                        $landlordLinks = [
                            ['route' => 'landlord.properties', 'active' => request()->routeIs('landlord.properties') || request()->routeIs('landlord.dashboard'), 'label' => 'My Listed Houses', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                            ['route' => 'landlord.properties.create', 'active' => request()->routeIs('landlord.properties.create'), 'label' => 'Register New House', 'icon' => 'M12 4v16m8-8H4'],
                        ];
                    @endphp
                    @foreach ($landlordLinks as $item)
                        <a href="{{ route($item['route']) }}"
                            class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-colors duration-150 {{ $item['active'] ? 'bg-[var(--to-deep)] text-white shadow-inner shadow-black/20' : 'text-[var(--to-ice)]/80 hover:bg-white/10 hover:text-white' }}">
                            @if ($item['active'])
                                <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-[var(--to-bright)]" aria-hidden="true"></span>
                            @endif
                            <svg class="w-4 h-4 shrink-0 {{ $item['active'] ? 'text-[var(--to-bright)]' : 'text-[var(--to-aqua)]/75' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}" />
                            </svg>
                            <span class="truncate">{{ __($item['label']) }}</span>
                        </a>
                    @endforeach
                @else
                    @php
                        $studentLinks = [
                            ['route' => 'properties.directory', 'active' => request()->routeIs('properties.directory'), 'label' => 'Find Houses', 'icon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
                            ['route' => 'housemates.index', 'active' => request()->routeIs('housemates*'), 'label' => 'Find Housemates', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                            ['route' => 'student.accommodation', 'active' => request()->routeIs('student.accommodation*'), 'label' => 'My Accommodation', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                        ];
                    @endphp
                    @foreach ($studentLinks as $item)
                        <a href="{{ route($item['route']) }}"
                            class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-colors duration-150 {{ $item['active'] ? 'bg-[var(--to-deep)] text-white shadow-inner shadow-black/20' : 'text-[var(--to-ice)]/80 hover:bg-white/10 hover:text-white' }}">
                            @if ($item['active'])
                                <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-[var(--to-bright)]" aria-hidden="true"></span>
                            @endif
                            <svg class="w-4 h-4 shrink-0 {{ $item['active'] ? 'text-[var(--to-bright)]' : 'text-[var(--to-aqua)]/75' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}" />
                            </svg>
                            <span class="truncate">{{ __($item['label']) }}</span>
                        </a>
                    @endforeach
                @endif
            </div>

            <!-- Communication & Account Section -->
            <div class="space-y-1 pt-4 border-t border-white/10">
                <p class="px-3 text-[11px] font-semibold text-[var(--to-aqua)]/75 mb-2">
                    Communication
                </p>
                @php $chatActive = request()->routeIs('chat*'); @endphp
                <a href="{{ route('chat.index') }}"
                    class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-colors duration-150 {{ $chatActive ? 'bg-[var(--to-deep)] text-white shadow-inner shadow-black/20' : 'text-[var(--to-ice)]/80 hover:bg-white/10 hover:text-white' }}">
                    @if ($chatActive)
                        <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-[var(--to-bright)]" aria-hidden="true"></span>
                    @endif
                    <svg class="w-4 h-4 shrink-0 {{ $chatActive ? 'text-[var(--to-bright)]' : 'text-[var(--to-aqua)]/75' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <span class="truncate">{{ __('Messages') }}</span>
                </a>

                @if (Auth::user()->role === 'student')
                    @php $reportsActive = request()->routeIs('landlord-reports*'); @endphp
                    <a href="{{ route('landlord-reports.index') }}"
                        class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-colors duration-150 {{ $reportsActive ? 'bg-[var(--to-deep)] text-white shadow-inner shadow-black/20' : 'text-[var(--to-ice)]/80 hover:bg-white/10 hover:text-white' }}">
                        @if ($reportsActive)
                            <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-[var(--to-bright)]" aria-hidden="true"></span>
                        @endif
                        <svg class="w-4 h-4 shrink-0 {{ $reportsActive ? 'text-[var(--to-bright)]' : 'text-[var(--to-aqua)]/75' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span class="truncate">{{ __('My Landlord Reports') }}</span>
                    </a>
                @endif
            </div>
        </nav>

        <!-- Sidebar Bottom Account Summary -->
        <div class="p-3.5 border-t border-white/10 bg-black/15">
            <a href="{{ route('profile.edit') }}"
                class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-white/10 transition-colors duration-150">
                @if (Auth::user()->avatar)
                    <img src="{{ Auth::user()->avatar }}" alt="{{ Auth::user()->name }}"
                        class="w-9 h-9 rounded-full object-cover shrink-0 border border-[var(--to-aqua)]/40">
                @else
                    <span class="w-9 h-9 rounded-full bg-[var(--to-primary)] text-white shrink-0 flex items-center justify-center text-xs font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </span>
                @endif
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold text-white truncate" title="{{ Auth::user()->name }}">
                        {{ \Illuminate\Support\Str::words(Auth::user()->name, 2, '...') }}
                    </p>
                    <p class="text-[11px] text-[var(--to-aqua)]/85 capitalize truncate">
                        {{ Auth::user()->role }} account
                    </p>
                </div>
            </a>
        </div>
    </aside>

    <!-- Sticky Top Utility Bar -->
    <header class="sticky top-0 z-30 h-16 lg:pl-64 bg-white/90 backdrop-blur-md border-b border-[var(--to-border)] shadow-xs">
        <div class="h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <!-- Left: Mobile Menu Trigger + Compact Brand / Context -->
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" @click="open = true"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] text-[var(--to-deepest)] hover:border-[var(--to-primary)] transition-colors"
                    aria-label="Open navigation menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <a href="{{ route('dashboard') }}" class="flex lg:hidden items-center gap-2.5 min-w-0">
                    <img src="{{ asset('images/uitm-logo.png') }}" alt="UiTM Logo" class="h-8 w-auto object-contain shrink-0">
                    <div class="min-w-0">
                        <span class="text-xs font-extrabold text-[var(--to-deepest)] block leading-tight truncate">
                            NR Accommodation Portal
                        </span>
                        <span class="text-[11px] text-[var(--to-deep)] font-semibold block truncate">
                            UiTM Melaka Jasin
                        </span>
                    </div>
                </a>

                <div class="hidden lg:flex items-center gap-2 text-xs text-[var(--to-ink-muted)] font-medium">
                    <span class="text-[var(--to-deepest)] font-bold">UiTM Non-Resident Housing</span>
                    <span class="text-[var(--to-border-strong)]">/</span>
                    <span>
                        @if (request()->routeIs('properties.directory'))
                            Find Houses
                        @elseif (request()->routeIs('student.accommodation*'))
                            My Accommodation
                        @elseif (request()->routeIs('housemates*'))
                            Find Housemates
                        @elseif (request()->routeIs('chat*'))
                            Messages
                        @else
                            Portal Workspace
                        @endif
                    </span>
                </div>
            </div>

            <!-- Right: Notification Bell, Role Pill & Profile Dropdown -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <!-- Universal Notification Bell -->
                @include('components.notification-bell')

                <!-- Role Pill -->
                <span class="hidden sm:inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-lg capitalize border
                    {{ Auth::user()->role === 'admin' ? 'bg-[var(--to-deepest)] text-[var(--to-aqua)] border-[var(--to-deep)]' : '' }}
                    {{ Auth::user()->role === 'landlord' ? 'bg-amber-50 text-amber-900 border-amber-200' : '' }}
                    {{ Auth::user()->role === 'student' ? 'bg-[var(--to-ice)] text-[var(--to-deepest)] border-[var(--to-border-strong)]' : '' }}">
                    {{ Auth::user()->role }}
                </span>

                <x-dropdown align="right" width="64">
                    <x-slot name="trigger">
                        <button
                            class="btn-clay-soft inline-flex items-center gap-2 px-3 py-1.5 text-xs font-semibold rounded-xl cursor-pointer"
                            title="{{ Auth::user()->name }}">
                            @if (Auth::user()->avatar)
                                <img id="nav-user-avatar" src="{{ Auth::user()->avatar }}" alt="{{ Auth::user()->name }}"
                                    class="w-6 h-6 rounded-full object-cover shrink-0 border border-[var(--to-border)]">
                            @else
                                <span id="nav-user-avatar"
                                    class="w-6 h-6 rounded-full bg-[var(--to-deep)] text-white shrink-0 flex items-center justify-center text-[11px] font-bold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                            @endif
                            <span class="hidden sm:inline-block truncate max-w-[160px] whitespace-nowrap text-left align-middle text-[var(--to-ink)]">
                                {{ \Illuminate\Support\Str::words(Auth::user()->name, 3, '...') }}
                            </span>
                            <svg class="fill-current h-3.5 w-3.5 text-[var(--to-ink-muted)] shrink-0" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <!-- User Identity Summary Header -->
                        <div class="px-4 py-3 border-b border-[var(--to-border)] bg-[var(--to-surface-tint)]">
                            <p class="text-[11px] font-semibold text-[var(--to-ink-muted)]">Signed in as</p>
                            <p class="text-xs font-bold text-[var(--to-ink)] truncate mt-0.5" title="{{ Auth::user()->name }}">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-[11px] text-[var(--to-ink-muted)] truncate mt-0.5">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <div class="py-1">
                            <x-dropdown-link :href="route('profile.edit')" class="text-xs text-[var(--to-ink)]">
                                {{ __('My Profile') }}
                            </x-dropdown-link>
                            @if (Auth::user()->role === 'student')
                                <x-dropdown-link :href="route('landlord-reports.index')" class="text-xs text-[var(--to-ink)]">
                                    {{ __('My Landlord Reports') }}
                                </x-dropdown-link>
                            @endif
                            <x-dropdown-link :href="route('notifications.preferences')" class="text-xs flex items-center justify-between text-[var(--to-ink)]">
                                <span>{{ __('Notification Settings') }}</span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-[var(--to-ice)] text-[var(--to-deep)]">Email</span>
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="text-xs text-rose-700 font-semibold hover:bg-rose-50">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </header>

    <!-- Mobile Slide-Over Sidebar Drawer -->
    <div x-show="open" x-cloak style="display: none;" class="fixed inset-0 z-50 lg:hidden flex">
        <div x-show="open"
            x-transition:enter="transition-opacity ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="open = false"
            class="fixed inset-0 bg-[#062C30]/60 backdrop-blur-xs">
        </div>

        <aside x-show="open"
            x-transition:enter="transition-transform ease-out duration-200"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition-transform ease-in duration-150"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="relative w-72 max-w-[85vw] bg-[var(--to-deepest)] text-white flex flex-col shadow-2xl border-r border-white/10">
            <div class="h-16 px-5 flex items-center justify-between border-b border-white/10">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-lg bg-white p-1 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/uitm-logo.png') }}" alt="UiTM Logo" class="h-6 w-auto object-contain">
                    </div>
                    <div class="min-w-0">
                        <span class="text-xs font-extrabold text-white block truncate">NR Accommodation</span>
                        <span class="text-[11px] text-[var(--to-aqua)] block truncate">UiTM Melaka Jasin</span>
                    </div>
                </a>
                <button type="button" @click="open = false"
                    class="w-8 h-8 rounded-lg text-[var(--to-aqua)] hover:bg-white/10 flex items-center justify-center"
                    aria-label="Close navigation menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3.5 py-5 space-y-1.5">
                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.properties') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.properties') ? 'bg-[var(--to-deep)] text-white' : 'text-[var(--to-ice)]/80 hover:bg-white/10' }}">
                        {{ __('Verification Queue') }}
                    </a>
                    <a href="{{ route('admin.properties.all') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.properties.all') ? 'bg-[var(--to-deep)] text-white' : 'text-[var(--to-ice)]/80 hover:bg-white/10' }}">
                        {{ __('All Properties') }}
                    </a>
                    <a href="{{ route('admin.landlords') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.landlords') ? 'bg-[var(--to-deep)] text-white' : 'text-[var(--to-ice)]/80 hover:bg-white/10' }}">
                        {{ __('Landlords') }}
                    </a>
                    <a href="{{ route('admin.landlord-reports.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.landlord-reports*') ? 'bg-[var(--to-deep)] text-white' : 'text-[var(--to-ice)]/80 hover:bg-white/10' }}">
                        {{ __('Landlord Reports') }}
                    </a>
                @elseif (Auth::user()->role === 'landlord')
                    <a href="{{ route('landlord.properties') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('landlord.properties') || request()->routeIs('landlord.dashboard') ? 'bg-[var(--to-deep)] text-white' : 'text-[var(--to-ice)]/80 hover:bg-white/10' }}">
                        {{ __('My Listed Houses') }}
                    </a>
                    <a href="{{ route('landlord.properties.create') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('landlord.properties.create') ? 'bg-[var(--to-deep)] text-white' : 'text-[var(--to-ice)]/80 hover:bg-white/10' }}">
                        {{ __('Register New House') }}
                    </a>
                @else
                    <a href="{{ route('properties.directory') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('properties.directory') ? 'bg-[var(--to-deep)] text-white' : 'text-[var(--to-ice)]/80 hover:bg-white/10' }}">
                        {{ __('Find Houses') }}
                    </a>
                    <a href="{{ route('housemates.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('housemates*') ? 'bg-[var(--to-deep)] text-white' : 'text-[var(--to-ice)]/80 hover:bg-white/10' }}">
                        {{ __('Find Housemates') }}
                    </a>
                    <a href="{{ route('student.accommodation') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('student.accommodation*') ? 'bg-[var(--to-deep)] text-white' : 'text-[var(--to-ice)]/80 hover:bg-white/10' }}">
                        {{ __('My Accommodation') }}
                    </a>
                @endif

                <div class="pt-3 mt-3 border-t border-white/10">
                    <a href="{{ route('chat.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('chat*') ? 'bg-[var(--to-deep)] text-white' : 'text-[var(--to-ice)]/80 hover:bg-white/10' }}">
                        {{ __('Messages') }}
                    </a>
                </div>
            </nav>
        </aside>
    </div>
</div>
