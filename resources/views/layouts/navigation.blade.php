@php
    $activeNavKey = '';
    $navRole = Auth::user()?->role;
    if ($navRole === 'admin') {
        if (request()->routeIs('admin.dashboard')) $activeNavKey = 'admin.dashboard';
        elseif (request()->routeIs('admin.properties')) $activeNavKey = 'admin.properties';
        elseif (request()->routeIs('admin.properties.all')) $activeNavKey = 'admin.properties.all';
        elseif (request()->routeIs('admin.landlords')) $activeNavKey = 'admin.landlords';
        elseif (request()->routeIs('admin.landlord-reports*')) $activeNavKey = 'admin.landlord-reports';
        elseif (request()->routeIs('admin.reports*')) $activeNavKey = 'admin.reports';
    } elseif ($navRole === 'landlord') {
        if (request()->routeIs('landlord.properties') || request()->routeIs('landlord.dashboard')) $activeNavKey = 'landlord.properties';
        elseif (request()->routeIs('landlord.applications')) $activeNavKey = 'landlord.applications';
        elseif (request()->routeIs('landlord.properties.create')) $activeNavKey = 'landlord.properties.create';
    } else {
        if (request()->routeIs('properties.directory')) $activeNavKey = 'properties.directory';
        elseif (request()->routeIs('housemates*')) $activeNavKey = 'housemates.index';
        elseif (request()->routeIs('student.accommodation*')) $activeNavKey = 'student.accommodation';
        elseif (request()->routeIs('landlord-reports*')) $activeNavKey = 'landlord-reports.index';
    }
    if (request()->routeIs('chat*')) $activeNavKey = 'chat.index';
@endphp

<div x-data="{ open: false }" @keydown.escape.window="open = false" class="print:hidden">
    <!-- Desktop Fixed Frosted Glass Sidebar (Glassy V24-Inspired Teal Ocean) -->
    <aside aria-label="Primary Sidebar"
        x-data="{
            activeKey: '{{ $activeNavKey }}',
            pillReady: false,
            pillAnimated: false,
            pillTop: 0,
            pillLeft: 0,
            pillWidth: 0,
            pillHeight: 0,
            tooltipText: '',
            tooltipTop: 0,
            tooltipVisible: false,
            syncPill(animate = false) {
                const nav = this.$refs.desktopNav;
                if (!nav || !this.activeKey) {
                    this.pillReady = false;
                    return;
                }
                const target = nav.querySelector(`[data-nav-key='${this.activeKey}']`);
                if (!target) {
                    this.pillReady = false;
                    return;
                }
                const navRect = nav.getBoundingClientRect();
                const elRect = target.getBoundingClientRect();
                this.pillAnimated = animate;
                this.pillTop = (elRect.top - navRect.top) + nav.scrollTop;
                this.pillLeft = elRect.left - navRect.left;
                this.pillWidth = elRect.width;
                this.pillHeight = elRect.height;
                this.pillReady = true;
            },
            navigateTo(e, key, el) {
                if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
                if (this.activeKey === key) return;
                e.preventDefault();
                this.tooltipVisible = false;
                this.activeKey = key;
                this.syncPill(true);
                setTimeout(() => {
                    if (typeof window.showGlobalLoader === 'function') {
                        window.showGlobalLoader('Loading...', '');
                    }
                    window.location.href = el.href;
                }, 260);
            },
            showTooltip(label, el) {
                if (!sidebarCollapsed || !this.$refs.sidebarAside) return;
                const asideRect = this.$refs.sidebarAside.getBoundingClientRect();
                const elRect = el.getBoundingClientRect();
                this.tooltipText = label;
                this.tooltipTop = (elRect.top - asideRect.top) + (elRect.height / 2);
                this.tooltipVisible = true;
            },
            hideTooltip() {
                this.tooltipVisible = false;
            },
            init() {
                this.$nextTick(() => {
                    this.syncPill(false);
                    setTimeout(() => this.syncPill(false), 80);
                });
                this.$watch('sidebarCollapsed', () => {
                    this.tooltipVisible = false;
                    this.$nextTick(() => {
                        this.syncPill(true);
                        setTimeout(() => this.syncPill(true), 320);
                    });
                });
                window.addEventListener('resize', () => this.syncPill(false));
            }
        }"
        x-ref="sidebarAside"
        :class="sidebarCollapsed ? 'lg:w-20' : 'lg:w-64'"
        class="sidebar-glass hidden lg:flex lg:fixed lg:inset-y-0 lg:left-0 lg:z-40 lg:flex-col text-white transition-[width] duration-300 ease-out">

        <!-- Custom Animated Floating Glass Tooltip (Shown in Collapsed Mode) -->
        <div x-show="tooltipVisible && sidebarCollapsed"
            x-cloak
            :style="`top: ${tooltipTop}px;`"
            class="absolute left-[calc(100%+12px)] -translate-y-1/2 z-[60] pointer-events-none">
            <div x-show="tooltipVisible && sidebarCollapsed"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-x-2 scale-95"
                x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                x-transition:leave="transition ease-in duration-120"
                x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                x-transition:leave-end="opacity-0 -translate-x-1 scale-95"
                class="sidebar-floating-tooltip px-3.5 py-2 rounded-xl text-xs font-semibold tracking-wide whitespace-nowrap flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-[var(--to-bright)] shrink-0"></span>
                <span x-text="tooltipText"></span>
            </div>
        </div>

        <!-- Circular Collapse / Expand Toggle Button -->
        <button type="button"
            @click="toggleSidebar()"
            :aria-label="sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
            class="sidebar-toggle-btn absolute -right-3.5 top-5 z-50 w-7 h-7 rounded-full flex items-center justify-center cursor-pointer">
            <svg class="w-3.5 h-3.5 transition-transform duration-300"
                :class="sidebarCollapsed ? 'rotate-180' : ''"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <!-- Official Branding Header -->
        <div class="h-16 flex items-center border-b border-white/10 shrink-0"
            :class="sidebarCollapsed ? 'justify-center px-2' : 'px-5'">
            <a href="{{ route('dashboard') }}"
                @mouseenter="showTooltip('NR Accommodation Portal', $el)"
                @mouseleave="hideTooltip()"
                class="flex items-center gap-3 group min-w-0"
                :class="sidebarCollapsed ? 'justify-center' : ''">
                <div class="w-9 h-9 rounded-xl bg-white/95 p-1 flex items-center justify-center shrink-0 shadow-sm transition-transform duration-200 group-hover:scale-105">
                    <img src="{{ asset('images/uitm-logo.png') }}" alt="UiTM Logo" class="h-7 w-auto object-contain">
                </div>
                <div x-show="!sidebarCollapsed" x-transition.opacity.duration.150ms class="min-w-0">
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
        <nav x-ref="desktopNav"
            class="relative flex-1 overflow-y-auto overflow-x-hidden py-5 space-y-6"
            :class="sidebarCollapsed ? 'px-2.5' : 'px-3.5'">

            <!-- Gliding White Active Pill -->
            <div x-show="pillReady"
                x-cloak
                class="sidebar-sliding-pill"
                :class="[pillAnimated ? 'pill-animated' : '', sidebarCollapsed ? 'rounded-2xl' : 'rounded-xl']"
                :style="`transform: translate3d(${pillLeft}px, ${pillTop}px, 0); width: ${pillWidth}px; height: ${pillHeight}px;`"
                aria-hidden="true">
            </div>

            <div class="space-y-1.5 relative z-10">
                <p x-show="!sidebarCollapsed" class="px-3 text-[11px] font-semibold text-[var(--to-aqua)]/75 mb-2 tracking-wide">
                    Workspace
                </p>

                @if ($navRole === 'admin')
                    @php
                        $adminLinks = [
                            ['key' => 'admin.dashboard', 'route' => 'admin.dashboard', 'label' => 'Overview', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                            ['key' => 'admin.properties', 'route' => 'admin.properties', 'label' => 'Verification Queue', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                            ['key' => 'admin.properties.all', 'route' => 'admin.properties.all', 'label' => 'All Properties', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                            ['key' => 'admin.landlords', 'route' => 'admin.landlords', 'label' => 'Landlords', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                            ['key' => 'admin.landlord-reports', 'route' => 'admin.landlord-reports.index', 'label' => 'Landlord Reports', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
                            ['key' => 'admin.reports', 'route' => 'admin.reports', 'label' => 'Governance Reports', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                        ];
                    @endphp
                    @foreach ($adminLinks as $item)
                        <a href="{{ route($item['route']) }}"
                            data-no-loader
                            data-nav-key="{{ $item['key'] }}"
                            :data-active="activeKey === '{{ $item['key'] }}' ? 'true' : 'false'"
                            :data-collapsed="sidebarCollapsed ? 'true' : 'false'"
                            @click="navigateTo($event, '{{ $item['key'] }}', $el)"
                            @mouseenter="showTooltip('{{ __($item['label']) }}', $el)"
                            @mouseleave="hideTooltip()"
                            :class="[
                                sidebarCollapsed ? 'w-11 h-11 mx-auto justify-center rounded-2xl' : 'px-3.5 py-2.5 rounded-xl',
                                activeKey === '{{ $item['key'] }}' ? 'text-[var(--to-deepest)] font-bold' : 'text-[var(--to-ice)]/80 font-medium'
                            ]"
                            class="sidebar-nav-item flex items-center gap-3 text-sm">
                            <svg class="sidebar-nav-icon w-[19px] h-[19px] shrink-0"
                                :class="activeKey === '{{ $item['key'] }}' ? 'text-[var(--to-deep)]' : 'text-[var(--to-aqua)]/85'"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}" />
                            </svg>
                            <span x-show="!sidebarCollapsed" class="truncate">{{ __($item['label']) }}</span>
                        </a>
                    @endforeach
                @elseif ($navRole === 'landlord')
                    @php
                        $landlordLinks = [
                            ['key' => 'landlord.properties', 'route' => 'landlord.properties', 'label' => 'My Listed Houses', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                            ['key' => 'landlord.applications', 'route' => 'landlord.applications', 'label' => 'Rental Applications', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                            ['key' => 'landlord.properties.create', 'route' => 'landlord.properties.create', 'label' => 'Register New House', 'icon' => 'M12 4v16m8-8H4'],
                        ];
                    @endphp
                    @foreach ($landlordLinks as $item)
                        <a href="{{ route($item['route']) }}"
                            data-no-loader
                            data-nav-key="{{ $item['key'] }}"
                            :data-active="activeKey === '{{ $item['key'] }}' ? 'true' : 'false'"
                            :data-collapsed="sidebarCollapsed ? 'true' : 'false'"
                            @click="navigateTo($event, '{{ $item['key'] }}', $el)"
                            @mouseenter="showTooltip('{{ __($item['label']) }}', $el)"
                            @mouseleave="hideTooltip()"
                            :class="[
                                sidebarCollapsed ? 'w-11 h-11 mx-auto justify-center rounded-2xl' : 'px-3.5 py-2.5 rounded-xl',
                                activeKey === '{{ $item['key'] }}' ? 'text-[var(--to-deepest)] font-bold' : 'text-[var(--to-ice)]/80 font-medium'
                            ]"
                            class="sidebar-nav-item flex items-center gap-3 text-sm">
                            <svg class="sidebar-nav-icon w-[19px] h-[19px] shrink-0"
                                :class="activeKey === '{{ $item['key'] }}' ? 'text-[var(--to-deep)]' : 'text-[var(--to-aqua)]/85'"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}" />
                            </svg>
                            <span x-show="!sidebarCollapsed" class="truncate">{{ __($item['label']) }}</span>
                        </a>
                    @endforeach
                @else
                    @php
                        $studentLinks = [
                            ['key' => 'properties.directory', 'route' => 'properties.directory', 'label' => 'Find Houses', 'icon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
                            ['key' => 'housemates.index', 'route' => 'housemates.index', 'label' => 'Find Housemates', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                            ['key' => 'student.accommodation', 'route' => 'student.accommodation', 'label' => 'My Accommodation', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                        ];
                    @endphp
                    @foreach ($studentLinks as $item)
                        <a href="{{ route($item['route']) }}"
                            data-no-loader
                            data-nav-key="{{ $item['key'] }}"
                            :data-active="activeKey === '{{ $item['key'] }}' ? 'true' : 'false'"
                            :data-collapsed="sidebarCollapsed ? 'true' : 'false'"
                            @click="navigateTo($event, '{{ $item['key'] }}', $el)"
                            @mouseenter="showTooltip('{{ __($item['label']) }}', $el)"
                            @mouseleave="hideTooltip()"
                            :class="[
                                sidebarCollapsed ? 'w-11 h-11 mx-auto justify-center rounded-2xl' : 'px-3.5 py-2.5 rounded-xl',
                                activeKey === '{{ $item['key'] }}' ? 'text-[var(--to-deepest)] font-bold' : 'text-[var(--to-ice)]/80 font-medium'
                            ]"
                            class="sidebar-nav-item flex items-center gap-3 text-sm">
                            <svg class="sidebar-nav-icon w-[19px] h-[19px] shrink-0"
                                :class="activeKey === '{{ $item['key'] }}' ? 'text-[var(--to-deep)]' : 'text-[var(--to-aqua)]/85'"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}" />
                            </svg>
                            <span x-show="!sidebarCollapsed" class="truncate">{{ __($item['label']) }}</span>
                        </a>
                    @endforeach
                @endif
            </div>

            <!-- Communication & Support Section -->
            <div class="space-y-1.5 pt-4 border-t border-white/10 relative z-10">
                <p x-show="!sidebarCollapsed" class="px-3 text-[11px] font-semibold text-[var(--to-aqua)]/75 mb-2 tracking-wide">
                    Communication
                </p>
                <a href="{{ route('chat.index') }}"
                    data-no-loader
                    data-nav-key="chat.index"
                    :data-active="activeKey === 'chat.index' ? 'true' : 'false'"
                    :data-collapsed="sidebarCollapsed ? 'true' : 'false'"
                    @click="navigateTo($event, 'chat.index', $el)"
                    @mouseenter="showTooltip('{{ __('Messages') }}', $el)"
                    @mouseleave="hideTooltip()"
                    :class="[
                        sidebarCollapsed ? 'w-11 h-11 mx-auto justify-center rounded-2xl' : 'px-3.5 py-2.5 rounded-xl',
                        activeKey === 'chat.index' ? 'text-[var(--to-deepest)] font-bold' : 'text-[var(--to-ice)]/80 font-medium'
                    ]"
                    class="sidebar-nav-item flex items-center gap-3 text-sm">
                    <svg class="sidebar-nav-icon w-[19px] h-[19px] shrink-0"
                        :class="activeKey === 'chat.index' ? 'text-[var(--to-deep)]' : 'text-[var(--to-aqua)]/85'"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <span x-show="!sidebarCollapsed" class="truncate">{{ __('Messages') }}</span>
                </a>

                @if ($navRole === 'student')
                    <a href="{{ route('landlord-reports.index') }}"
                        data-no-loader
                        data-nav-key="landlord-reports.index"
                        :data-active="activeKey === 'landlord-reports.index' ? 'true' : 'false'"
                        :data-collapsed="sidebarCollapsed ? 'true' : 'false'"
                        @click="navigateTo($event, 'landlord-reports.index', $el)"
                        @mouseenter="showTooltip('{{ __('My Landlord Reports') }}', $el)"
                        @mouseleave="hideTooltip()"
                        :class="[
                            sidebarCollapsed ? 'w-11 h-11 mx-auto justify-center rounded-2xl' : 'px-3.5 py-2.5 rounded-xl',
                            activeKey === 'landlord-reports.index' ? 'text-[var(--to-deepest)] font-bold' : 'text-[var(--to-ice)]/80 font-medium'
                        ]"
                        class="sidebar-nav-item flex items-center gap-3 text-sm">
                        <svg class="sidebar-nav-icon w-[19px] h-[19px] shrink-0"
                            :class="activeKey === 'landlord-reports.index' ? 'text-[var(--to-deep)]' : 'text-[var(--to-aqua)]/85'"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span x-show="!sidebarCollapsed" class="truncate">{{ __('My Landlord Reports') }}</span>
                    </a>
                @endif
            </div>
        </nav>

        <!-- Sidebar Bottom Frosted Profile Card -->
        <div class="p-3 border-t border-white/10">
            @auth
                <a href="{{ route('profile.edit') }}"
                    @mouseenter="showTooltip('{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})', $el)"
                    @mouseleave="hideTooltip()"
                    :class="sidebarCollapsed ? 'justify-center p-2 hover:scale-105' : 'p-2.5'"
                    class="sidebar-profile-glass flex items-center gap-3 rounded-2xl">
                    @if (Auth::user()->avatar)
                        <img src="{{ Auth::user()->avatar }}" alt="{{ Auth::user()->name }}"
                            class="w-9 h-9 rounded-full object-cover shrink-0 border-2 border-[var(--to-aqua)]/45 shadow-xs">
                    @else
                        <span class="w-9 h-9 rounded-full bg-[var(--to-primary)] text-white shrink-0 flex items-center justify-center text-xs font-extrabold border border-white/25 shadow-xs">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </span>
                    @endif
                    <div x-show="!sidebarCollapsed" class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-white truncate">
                            {{ strtoupper(\Illuminate\Support\Str::words(Auth::user()->name, 2, '...')) }}
                        </p>
                        <p class="text-[11px] text-[var(--to-aqua)]/85 capitalize truncate">
                            {{ Auth::user()->role }} account
                        </p>
                    </div>
                    <svg x-show="!sidebarCollapsed" class="w-4 h-4 text-[var(--to-aqua)]/70 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            @else
                <a href="{{ route('login') }}"
                    :class="sidebarCollapsed ? 'justify-center p-2 hover:scale-105' : 'p-2.5'"
                    class="sidebar-profile-glass flex items-center justify-center gap-2 rounded-2xl text-xs font-bold text-white">
                    <span x-show="!sidebarCollapsed">{{ __('Sign In') }}</span>
                    <svg x-show="sidebarCollapsed" class="w-5 h-5 text-[var(--to-aqua)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                </a>
            @endauth
        </div>
    </aside>

    <!-- Sticky Top Utility Bar -->
    <header :class="sidebarCollapsed ? 'lg:pl-20' : 'lg:pl-64'"
        class="sticky top-0 z-30 h-16 transition-[padding] duration-300 ease-out bg-white/90 backdrop-blur-md border-b border-[var(--to-border)] shadow-xs">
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
                    <img src="{{ asset('images/favicon-uitm.png') }}" alt="UiTM Crest" class="h-8 w-8 object-contain shrink-0">
                    <div class="min-w-0">
                        <span class="text-xs font-extrabold text-[var(--to-deepest)] block leading-tight truncate">
                            UiTM NR Housing
                        </span>
                        <span class="text-[11px] text-[var(--to-deep)] font-semibold block truncate">
                            Melaka Jasin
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
                        @elseif (request()->routeIs('landlord.applications'))
                            Rental Applications
                        @elseif (request()->routeIs('landlord.properties.create'))
                            Register New House
                        @elseif (request()->routeIs('landlord.*'))
                            Landlord Portal
                        @elseif (request()->routeIs('admin.dashboard'))
                            Admin Overview
                        @elseif (request()->routeIs('admin.properties'))
                            Verification Queue
                        @elseif (request()->routeIs('admin.properties.all'))
                            All Properties
                        @elseif (request()->routeIs('admin.landlords'))
                            Landlords Directory
                        @elseif (request()->routeIs('admin.landlord-reports*'))
                            Incident Reports
                        @elseif (request()->routeIs('admin.reports*'))
                            Governance Reports
                        @elseif (request()->routeIs('chat*'))
                            Messages
                        @elseif (request()->routeIs('landlord-reports*'))
                            My Reports
                        @elseif (request()->routeIs('profile*'))
                            My Profile
                        @else
                            Portal Workspace
                        @endif
                    </span>
                </div>
            </div>

            <!-- Right: Notification Bell, Role Pill & Profile Dropdown -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @auth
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
                                    {{ strtoupper(\Illuminate\Support\Str::words(Auth::user()->name, 3, '...')) }}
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
                                <p class="text-xs font-bold text-[var(--to-ink)] truncate mt-0.5" title="{{ strtoupper(Auth::user()->name) }}">
                                    {{ strtoupper(Auth::user()->name) }}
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
                                        onclick="event.preventDefault(); if (typeof window.showGlobalLoader === 'function') { window.showGlobalLoader('Signing out...', ''); } this.closest('form').submit();"
                                        class="text-xs text-rose-700 font-semibold hover:bg-rose-50">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </div>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="btn-clay-soft inline-flex items-center px-3.5 py-1.5 text-xs font-semibold rounded-xl">
                        {{ __('Sign In') }}
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Mobile Slide-Over Frosted Glass Sidebar Drawer -->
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
            class="sidebar-glass relative w-72 max-w-[85vw] text-white flex flex-col shadow-2xl">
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
                @if ($navRole === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.dashboard') ? 'sidebar-pill-active font-bold' : 'text-[var(--to-ice)]/80 font-medium hover:bg-white/10' }}">
                        {{ __('Overview') }}
                    </a>
                    <a href="{{ route('admin.properties') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.properties') ? 'sidebar-pill-active font-bold' : 'text-[var(--to-ice)]/80 font-medium hover:bg-white/10' }}">
                        {{ __('Verification Queue') }}
                    </a>
                    <a href="{{ route('admin.properties.all') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.properties.all') ? 'sidebar-pill-active font-bold' : 'text-[var(--to-ice)]/80 font-medium hover:bg-white/10' }}">
                        {{ __('All Properties') }}
                    </a>
                    <a href="{{ route('admin.landlords') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.landlords') ? 'sidebar-pill-active font-bold' : 'text-[var(--to-ice)]/80 font-medium hover:bg-white/10' }}">
                        {{ __('Landlords') }}
                    </a>
                    <a href="{{ route('admin.landlord-reports.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.landlord-reports*') ? 'sidebar-pill-active font-bold' : 'text-[var(--to-ice)]/80 font-medium hover:bg-white/10' }}">
                        {{ __('Landlord Reports') }}
                    </a>
                    <a href="{{ route('admin.reports') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.reports*') ? 'sidebar-pill-active font-bold' : 'text-[var(--to-ice)]/80 font-medium hover:bg-white/10' }}">
                        {{ __('Governance Reports') }}
                    </a>
                @elseif ($navRole === 'landlord')
                    <a href="{{ route('landlord.properties') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('landlord.properties') || request()->routeIs('landlord.dashboard') ? 'sidebar-pill-active font-bold' : 'text-[var(--to-ice)]/80 font-medium hover:bg-white/10' }}">
                        {{ __('My Listed Houses') }}
                    </a>
                    <a href="{{ route('landlord.applications') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('landlord.applications') ? 'sidebar-pill-active font-bold' : 'text-[var(--to-ice)]/80 font-medium hover:bg-white/10' }}">
                        {{ __('Rental Applications') }}
                    </a>
                    <a href="{{ route('landlord.properties.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('landlord.properties.create') ? 'sidebar-pill-active font-bold' : 'text-[var(--to-ice)]/80 font-medium hover:bg-white/10' }}">
                        {{ __('Register New House') }}
                    </a>
                @else
                    <a href="{{ route('properties.directory') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('properties.directory') ? 'sidebar-pill-active font-bold' : 'text-[var(--to-ice)]/80 font-medium hover:bg-white/10' }}">
                        {{ __('Find Houses') }}
                    </a>
                    <a href="{{ route('housemates.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('housemates*') ? 'sidebar-pill-active font-bold' : 'text-[var(--to-ice)]/80 font-medium hover:bg-white/10' }}">
                        {{ __('Find Housemates') }}
                    </a>
                    <a href="{{ route('student.accommodation') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('student.accommodation*') ? 'sidebar-pill-active font-bold' : 'text-[var(--to-ice)]/80 font-medium hover:bg-white/10' }}">
                        {{ __('My Accommodation') }}
                    </a>
                @endif

                <div class="pt-3 mt-3 border-t border-white/10">
                    <a href="{{ route('chat.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm {{ request()->routeIs('chat*') ? 'sidebar-pill-active font-bold' : 'text-[var(--to-ice)]/80 font-medium hover:bg-white/10' }}">
                        {{ __('Messages') }}
                    </a>
                </div>
            </nav>
        </aside>
    </div>
</div>
