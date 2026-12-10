<x-app-layout>
    <div x-data="{
        resubmitModal: false,
        resubmitUrl: '',
        propertyTitle: '',
        currentReason: '',
        manageModalOpen: {{ session('open_room_modal') ? 'true' : 'false' }},
        activeManageProperty: {{ session('open_room_modal') ?? 'null' }},
        activeFilter: 'all',
        searchQuery: '',
        viewMode: 'list'
    }" class="py-7 sm:py-8 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Teal Ocean Portal Header -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 sm:p-7 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="space-y-1.5 min-w-0">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                        Listed Rental Properties
                    </h1>
                    <p class="text-xs sm:text-sm text-[var(--to-ice)]/85 max-w-2xl leading-relaxed">
                        Manage your registered rental houses, room vacancies, and incoming student applications.
                    </p>
                </div>

                <!-- Primary CTA: Register New Property -->
                <div class="shrink-0 flex items-center gap-3 self-start md:self-center">
                    <a href="{{ route('landlord.properties.create') }}"
                        class="btn-clay-primary inline-flex items-center gap-2 px-5 py-2.5 font-bold text-xs rounded-xl cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Register New Property</span>
                    </a>
                </div>
            </section>

            <!-- Pending Room Applications -->
            @if (isset($pendingApplications) && $pendingApplications->isNotEmpty())
                <section class="card-clay animate-enter border border-[var(--to-primary)]/40 p-5 space-y-3.5">
                    <div class="flex items-center justify-between gap-2 border-b border-[var(--to-border)] pb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-[var(--to-primary)]"></span>
                            <h2 class="text-sm font-extrabold text-[var(--to-ink)]">
                                Pending Student Applications
                            </h2>
                            <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-[var(--to-ice)] text-[var(--to-deepest)]">
                                {{ $pendingApplications->count() }}
                            </span>
                        </div>
                    </div>

                    <div class="divide-y divide-[var(--to-border)]/70">
                        @foreach ($pendingApplications as $app)
                            @php
                                $suggestedDeposit = $app->deposit_amount > 0 ? $app->deposit_amount : ($app->room?->price ?? (($app->room?->property?->monthly_rent ?? 0) / max(1, $app->room?->property?->room_count ?: 1)));
                            @endphp
                            <div class="py-3 first:pt-1 last:pb-1 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs">
                                <div class="space-y-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <strong class="text-sm text-[var(--to-deepest)] font-extrabold">{{ $app->student?->name ?? 'Enrolled Student' }}</strong>
                                        @if ($app->status === 'pending')
                                            <span class="bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold px-2 py-0.5 rounded-md">
                                                Pending Review
                                            </span>
                                        @elseif ($app->status === 'contract_offered')
                                            <span class="bg-slate-100 text-slate-700 text-[10px] font-bold px-2 py-0.5 rounded-md">
                                                Awaiting Signature
                                            </span>
                                        @elseif ($app->status === 'awaiting_deposit')
                                            <span class="bg-[var(--to-ice)] text-[var(--to-deepest)] text-[10px] font-bold px-2 py-0.5 rounded-md">
                                                Awaiting Deposit
                                            </span>
                                        @elseif ($app->status === 'payment_submitted')
                                            <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold px-2 py-0.5 rounded-md">
                                                Verify Deposit
                                            </span>
                                        @endif
                                        @if ($app->expires_at && $app->isCancellableByStudent())
                                            <div data-expiry-countdown="{{ $app->expires_at->toIso8601String() }}"
                                                title="Auto-expires: {{ $app->expires_at->format('d M Y, h:i A') }}"
                                                class="countdown-capsule countdown-capsule-sm {{ $app->is_expiring_soon ? 'is-warning' : '' }} inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg text-[10px] font-bold">
                                                <svg class="w-3 h-3 text-[var(--to-primary)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span class="text-[9px] uppercase tracking-wider font-extrabold text-[var(--to-ink-muted)] hidden sm:inline">Expires in</span>
                                                <span data-countdown-digits class="inline-flex items-center gap-0.5">
                                                    <span class="flip-unit">
                                                        <span class="flip-card" data-flip-unit="days">
                                                            <span class="flip-half flip-half-top"><span data-flip-top>00</span></span>
                                                            <span class="flip-half flip-half-bottom"><span data-flip-bottom>00</span></span>
                                                            <span class="flip-half flip-half-top flip-leaf-top"><span data-flip-leaf-top>00</span></span>
                                                            <span class="flip-half flip-half-bottom flip-leaf-bottom"><span data-flip-leaf-bottom>00</span></span>
                                                        </span>
                                                        <span class="flip-unit-label">d</span>
                                                    </span>
                                                    <span class="countdown-colon">:</span>
                                                    <span class="flip-unit">
                                                        <span class="flip-card" data-flip-unit="hours">
                                                            <span class="flip-half flip-half-top"><span data-flip-top>00</span></span>
                                                            <span class="flip-half flip-half-bottom"><span data-flip-bottom>00</span></span>
                                                            <span class="flip-half flip-half-top flip-leaf-top"><span data-flip-leaf-top>00</span></span>
                                                            <span class="flip-half flip-half-bottom flip-leaf-bottom"><span data-flip-leaf-bottom>00</span></span>
                                                        </span>
                                                        <span class="flip-unit-label">h</span>
                                                    </span>
                                                    <span class="countdown-colon">:</span>
                                                    <span class="flip-unit">
                                                        <span class="flip-card" data-flip-unit="mins">
                                                            <span class="flip-half flip-half-top"><span data-flip-top>00</span></span>
                                                            <span class="flip-half flip-half-bottom"><span data-flip-bottom>00</span></span>
                                                            <span class="flip-half flip-half-top flip-leaf-top"><span data-flip-leaf-top>00</span></span>
                                                            <span class="flip-half flip-half-bottom flip-leaf-bottom"><span data-flip-leaf-bottom>00</span></span>
                                                        </span>
                                                        <span class="flip-unit-label">m</span>
                                                    </span>
                                                    <span class="countdown-colon">:</span>
                                                    <span class="flip-unit">
                                                        <span class="flip-card flip-card-accent" data-flip-unit="secs">
                                                            <span class="flip-half flip-half-top"><span data-flip-top>00</span></span>
                                                            <span class="flip-half flip-half-bottom"><span data-flip-bottom>00</span></span>
                                                            <span class="flip-half flip-half-top flip-leaf-top"><span data-flip-leaf-top>00</span></span>
                                                            <span class="flip-half flip-half-bottom flip-leaf-bottom"><span data-flip-leaf-bottom>00</span></span>
                                                        </span>
                                                        <span class="flip-unit-label">s</span>
                                                    </span>
                                                </span>
                                            </div>
                                        @elseif ($app->isVerificationOverdue())
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-md bg-rose-50 text-rose-800 border border-rose-200">
                                                Verification Overdue (48h+)
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-[var(--to-ink-muted)] truncate">
                                        <span class="font-semibold text-[var(--to-ink-secondary)]">{{ $app->room?->room_name ?? 'Room' }}</span>
                                        ({{ $app->is_private ? 'Private' : 'Shared' }})
                                        &middot; {{ $app->room?->property?->title }}
                                        &middot; {{ $app->check_in_date ? $app->check_in_date->format('d M') : '-' }} &ndash; {{ $app->check_out_date ? $app->check_out_date->format('d M Y') : '-' }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-1.5 self-start sm:self-center shrink-0">
                                    <a href="{{ route('chat.start', ['receiverId' => $app->student_id, 'type' => 'property', 'ref_id' => $app->room?->property_id]) }}"
                                        title="Chat with student"
                                        class="p-2 rounded-xl border border-[var(--to-border-strong)] bg-white hover:bg-[var(--to-ice)] text-[var(--to-deep)] transition-colors inline-flex items-center justify-center">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                        </svg>
                                    </a>

                                    <button type="button"
                                        @click="$dispatch('open-reject-modal', { url: '{{ route('rental.applications.reject', $app->id) }}', student: {{ json_encode($app->student?->name ?? 'Student') }}, room: {{ json_encode($app->room?->room_name ?? 'Room') }} })"
                                        class="px-3 py-1.5 text-rose-700 hover:bg-rose-50 font-bold text-xs rounded-xl transition-colors cursor-pointer">
                                        Decline
                                    </button>

                                    @if ($app->status === 'payment_submitted')
                                        <button type="button"
                                            @click="$dispatch('open-verify-deposit-modal', {
                                                url: '{{ route('rental.applications.verify_deposit', $app->id) }}',
                                                reject_url: '{{ route('rental.applications.reject_deposit', $app->id) }}',
                                                student: {{ json_encode($app->student?->name ?? 'Student') }},
                                                room: {{ json_encode($app->room?->room_name ?? 'Room') }},
                                                deposit: {{ json_encode(number_format($app->deposit_amount, 2)) }},
                                                receipt: {{ json_encode($app->deposit_receipt ? route('rental.applications.deposit_receipt', $app->id) : '') }},
                                                receipt_is_image: {{ json_encode($app->deposit_receipt ? in_array(strtolower(pathinfo($app->deposit_receipt, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp']) : false) }},
                                                paid_at: {{ json_encode($app->deposit_paid_at ? $app->deposit_paid_at->format('d M Y, h:i A') : 'Recently') }}
                                            })"
                                            class="btn-clay-primary px-4 py-1.5 font-bold text-xs rounded-xl cursor-pointer">
                                            Verify Deposit
                                        </button>
                                    @else
                                        <button type="button"
                                            @click="$dispatch('open-contract-modal', {
                                                url: '{{ route('rental.applications.offer', $app->id) }}',
                                                student: {{ json_encode($app->student?->name ?? 'Student') }},
                                                room: {{ json_encode($app->room?->room_name ?? 'Room') }},
                                                property: {{ json_encode($app->room?->property?->title ?? 'Property') }},
                                                deposit: {{ (float) $suggestedDeposit }},
                                                rules: {{ json_encode($app->house_rules ?: ($app->room?->property?->house_rules ?? '')) }},
                                                contract: {{ json_encode($app->contract_terms ?: '') }},
                                                bank_name: {{ json_encode($app->room?->property?->bank_name ?? '') }},
                                                bank_account: {{ json_encode($app->room?->property?->bank_account_number ?? '') }},
                                                bank_holder: {{ json_encode($app->room?->property?->bank_account_holder ?: strtoupper(Auth::user()->name)) }},
                                                duitnow_qr: {{ json_encode($app->room?->property?->duitnow_qr ? media_url($app->room->property->duitnow_qr) : '') }}
                                            })"
                                            class="btn-clay-dark px-4 py-1.5 font-bold text-xs rounded-xl cursor-pointer">
                                            {{ $app->status === 'pending' ? 'Issue Contract' : 'Update Terms' }}
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Identity Verification Status Alert (Only shown when NOT yet verified) -->
            @if (!Auth::user()->isIdentityVerified())
                <div class="bg-amber-50 border border-amber-200 border-l-4 border-l-amber-500 p-5 rounded-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-xs">
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-900 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h2 class="text-xs font-extrabold text-amber-950">
                                    {{ (Auth::user()->verification_status ?? '') === 'pending_manual_review' ? 'Manual Identity Verification Pending' : 'Identity Verification Required (e-KYC)' }}
                                </h2>
                            </div>
                            <p class="text-xs text-amber-900 mt-0.5">
                                {{ (Auth::user()->verification_status ?? '') === 'pending_manual_review'
                                    ? 'Your manual verification photo is queued for Admin review.'
                                    : 'Complete a quick live MyKad & face scan to unlock publishing rental listings.' }}
                            </p>
                        </div>
                    </div>
                    @if ((Auth::user()->verification_status ?? '') !== 'pending_manual_review')
                        <a href="{{ route('landlord.ekyc') }}"
                            class="btn-clay-dark px-5 py-2.5 font-bold text-xs rounded-xl whitespace-nowrap self-start sm:self-center">
                            Verify Identity Now
                        </a>
                    @endif
                </div>
            @endif

            <!-- Quick KPI Stats Bar -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="stagger-item card-clay p-5" style="--stagger-index: 0;">
                    <div class="flex items-center justify-between text-[var(--to-ink-muted)] mb-2">
                        <span class="text-xs font-bold">Total Properties</span>
                        <div class="w-8 h-8 rounded-xl bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border)] flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-[var(--to-ink)] tabular-nums" data-count-up="{{ $stats['total'] ?? $properties->count() }}">{{ $stats['total'] ?? $properties->count() }}</span>
                        <span class="text-xs text-[var(--to-ink-muted)] font-medium">units registered</span>
                    </div>
                </div>

                <div class="stagger-item card-clay p-5" style="--stagger-index: 1;">
                    <div class="flex items-center justify-between text-[var(--to-ink-muted)] mb-2">
                        <span class="text-xs font-bold">Verified &amp; Live</span>
                        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-emerald-700 tabular-nums" data-count-up="{{ $stats['approved'] ?? 0 }}">{{ $stats['approved'] ?? 0 }}</span>
                        <span class="text-xs text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-md font-semibold">Live</span>
                    </div>
                </div>

                <div class="stagger-item card-clay p-5" style="--stagger-index: 2;">
                    <div class="flex items-center justify-between text-[var(--to-ink-muted)] mb-2">
                        <span class="text-xs font-bold">Pending Approval</span>
                        <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-amber-700 tabular-nums" data-count-up="{{ $stats['pending'] ?? 0 }}">{{ $stats['pending'] ?? 0 }}</span>
                        <span class="text-xs text-amber-900 bg-amber-50 px-2 py-0.5 rounded-md font-semibold">Admin Review</span>
                    </div>
                </div>

                <div class="stagger-item card-clay p-5" style="--stagger-index: 3;">
                    <div class="flex items-center justify-between text-[var(--to-ink-muted)] mb-2">
                        <span class="text-xs font-bold">Active Tenants</span>
                        <div class="w-8 h-8 rounded-xl bg-[var(--to-ice)] text-[var(--to-deep)] border border-[var(--to-border-strong)] flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-[var(--to-deep)] tabular-nums" data-count-up="{{ $stats['total_tenants'] ?? 0 }}">{{ $stats['total_tenants'] ?? 0 }}</span>
                        <span class="text-xs text-[var(--to-ink-muted)] font-medium">UiTM students</span>
                    </div>
                </div>
            </div>

            <!-- Management Controls: Search, Filter Tabs, and View Toggles -->
            <div class="card-clay p-4 sm:p-5">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">

                    <!-- Filter Tabs with Gliding Active Pill -->
                    <div x-data="{
                            tabLeft: 4,
                            tabWidth: 0,
                            tabReady: false,
                            syncTab() {
                                const wrap = this.$refs.tabWrap;
                                if (!wrap) return;
                                const btn = wrap.querySelector(`[data-filter-tab='${activeFilter}']`);
                                if (!btn) return;
                                this.tabLeft = btn.offsetLeft;
                                this.tabWidth = btn.offsetWidth;
                                this.tabReady = true;
                            },
                            init() {
                                this.$nextTick(() => this.syncTab());
                                this.$watch('activeFilter', () => this.$nextTick(() => this.syncTab()));
                                window.addEventListener('resize', () => this.syncTab());
                            }
                        }"
                        x-ref="tabWrap"
                        class="skeuo-well relative inline-flex flex-nowrap items-center gap-1 p-1 rounded-2xl max-w-full overflow-x-auto no-scrollbar">
                        <div x-show="tabReady" x-cloak
                            class="tab-glide-pill"
                            :style="`transform: translateX(${tabLeft}px); width: ${tabWidth}px;`"
                            aria-hidden="true"></div>

                        <button type="button" data-filter-tab="all" @click="activeFilter = 'all'"
                            :class="activeFilter === 'all' ? 'text-[var(--to-deepest)]' : 'text-[var(--to-ink-secondary)] hover:text-[var(--to-deepest)]'"
                            class="relative z-10 px-3 py-1.5 rounded-xl text-xs font-bold transition-colors cursor-pointer whitespace-nowrap shrink-0 tabular-nums">
                            All Properties <span class="ml-1 opacity-75">({{ $properties->count() }})</span>
                        </button>
                        <button type="button" data-filter-tab="verified" @click="activeFilter = 'verified'"
                            :class="activeFilter === 'verified' ? 'text-[var(--to-deepest)]' : 'text-[var(--to-ink-secondary)] hover:text-[var(--to-deepest)]'"
                            class="relative z-10 px-3 py-1.5 rounded-xl text-xs font-bold transition-colors cursor-pointer whitespace-nowrap shrink-0 tabular-nums">
                            Verified &amp; Live <span class="ml-1 font-extrabold">({{ $stats['approved'] ?? 0 }})</span>
                        </button>
                        <button type="button" data-filter-tab="pending" @click="activeFilter = 'pending'"
                            :class="activeFilter === 'pending' ? 'text-[var(--to-deepest)]' : 'text-[var(--to-ink-secondary)] hover:text-[var(--to-deepest)]'"
                            class="relative z-10 px-3 py-1.5 rounded-xl text-xs font-bold transition-colors cursor-pointer whitespace-nowrap shrink-0 tabular-nums">
                            Pending Approval <span class="ml-1 font-extrabold">({{ $stats['pending'] ?? 0 }})</span>
                        </button>
                        @if(($stats['rejected'] ?? 0) > 0)
                            <button type="button" data-filter-tab="rejected" @click="activeFilter = 'rejected'"
                                :class="activeFilter === 'rejected' ? 'text-[var(--to-deepest)]' : 'text-[var(--to-ink-secondary)] hover:text-[var(--to-deepest)]'"
                                class="relative z-10 px-3 py-1.5 rounded-xl text-xs font-bold transition-colors cursor-pointer whitespace-nowrap shrink-0 tabular-nums">
                                Needs Action <span class="ml-1 font-extrabold">({{ $stats['rejected'] }})</span>
                            </button>
                        @endif
                        <button type="button" data-filter-tab="archived" @click="activeFilter = 'archived'"
                            :class="activeFilter === 'archived' ? 'text-[var(--to-deepest)]' : 'text-[var(--to-ink-secondary)] hover:text-[var(--to-deepest)]'"
                            class="relative z-10 px-3 py-1.5 rounded-xl text-xs font-bold transition-colors cursor-pointer whitespace-nowrap shrink-0 tabular-nums">
                            Archived <span class="ml-1 font-extrabold">({{ $stats['archived'] ?? 0 }})</span>
                        </button>
                    </div>

                    <!-- Search & View Toggle -->
                    <div class="flex items-center gap-3 w-full lg:w-auto">
                        <div class="relative flex-1 lg:w-64 xl:w-72">
                            <svg class="w-4 h-4 text-[var(--to-ink-muted)] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input type="text" x-model="searchQuery" placeholder="Search by title, taman, or address..."
                                class="skeuo-well w-full pl-10 pr-4 py-2 rounded-xl text-xs text-[var(--to-ink)] placeholder:text-[var(--to-ink-muted)]/80 focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                        </div>

                        <div class="skeuo-well flex items-center p-1 rounded-xl shrink-0">
                            <button type="button" @click="viewMode = 'list'"
                                :class="viewMode === 'list' ? 'bg-white shadow-xs text-[var(--to-deepest)]' : 'text-[var(--to-ink-muted)] hover:text-[var(--to-ink)]'"
                                class="p-1.5 rounded-lg transition-colors cursor-pointer" title="List View" aria-label="List View">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                            </button>
                            <button type="button" @click="viewMode = 'grid'"
                                :class="viewMode === 'grid' ? 'bg-white shadow-xs text-[var(--to-deepest)]' : 'text-[var(--to-ink-muted)] hover:text-[var(--to-ink)]'"
                                class="p-1.5 rounded-lg transition-colors cursor-pointer" title="Grid View" aria-label="Grid View">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Properties Container -->
            <div :class="viewMode === 'grid' ? 'grid grid-cols-1 md:grid-cols-2 gap-5' : 'space-y-4'">
                @forelse($properties as $property)
                    @php
                        $titleSearch = strtolower($property->title . ' ' . $property->address);
                        $propStatus = $property->isArchived() ? 'archived' : $property->status;
                    @endphp
                    <article x-show="(activeFilter === 'all' || activeFilter === '{{ $propStatus }}') && (!searchQuery || '{{ addslashes($titleSearch) }}'.includes(searchQuery.toLowerCase()))"
                        class="card-clay card-clay-interactive p-6 flex flex-col justify-between gap-4 {{ $property->status === 'rejected' ? 'border-rose-300' : '' }} {{ $property->isArchived() ? 'opacity-80 hover:opacity-100' : '' }}">

                        <div :class="viewMode === 'grid' ? 'flex flex-col gap-5 h-full justify-between' : 'flex flex-col lg:flex-row lg:items-center justify-between gap-6'">

                            <!-- Left: Property Details & Badges -->
                            <div class="space-y-3.5 flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base sm:text-lg font-extrabold text-[var(--to-ink)]">{{ $property->title }}</h3>

                                    @if ($property->isArchived())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-[var(--to-well)] text-[var(--to-ink-secondary)] border border-[var(--to-border)]">
                                            Archived (Hidden from Search)
                                        </span>
                                    @elseif ($property->status === 'verified')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-900 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 mr-1.5"></span>
                                            Verified &amp; Live
                                        </span>
                                    @elseif($property->status === 'pending')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span>
                                            Pending Verification
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-800 border border-rose-200">
                                            Rejected by URHP
                                        </span>
                                    @endif

                                    @if ($property->gender_preference)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)]">
                                            {{ $property->gender_preference }}
                                        </span>
                                    @endif

                                    @if ($property->activeTenants->count() > 0)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-[var(--to-deepest)] text-[var(--to-bright)] tabular-nums">
                                            {{ $property->activeTenants->count() }} {{ Str::plural('Student', $property->activeTenants->count()) }} Staying
                                        </span>
                                    @endif
                                </div>

                                <!-- Physical Address -->
                                <div class="flex items-center text-xs text-[var(--to-ink-muted)]">
                                    <svg class="w-4 h-4 text-[var(--to-primary)] mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span class="truncate">{{ $property->address }}</span>
                                </div>

                                <!-- Key Specs Recessed Well -->
                                <div :class="viewMode === 'grid' ? 'grid-cols-2 divide-y divide-x' : 'grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x'"
                                    class="skeuo-well grid divide-[var(--to-border)] rounded-2xl text-xs overflow-hidden">
                                    <div class="p-3">
                                        <span class="block text-[11px] text-[var(--to-ink-muted)] font-semibold">Monthly Rent</span>
                                        <span class="text-base font-extrabold text-[var(--to-deepest)] tabular-nums">RM {{ number_format($property->monthly_rent, 0) }}</span>
                                    </div>
                                    <div class="p-3">
                                        <span class="block text-[11px] text-[var(--to-ink-muted)] font-semibold">Rooms &amp; Furnishing</span>
                                        <span class="text-xs font-bold text-[var(--to-ink)]">{{ $property->room_count }} Rooms, {{ $property->furnishing }}</span>
                                    </div>
                                    <div class="p-3">
                                        <span class="block text-[11px] text-[var(--to-ink-muted)] font-semibold">Distance</span>
                                        <span class="text-xs font-bold text-[var(--to-ink)] tabular-nums">{{ $property->distance_km }} KM to Campus</span>
                                    </div>
                                    <div class="p-3">
                                        <span class="block text-[11px] text-[var(--to-ink-muted)] font-semibold">Ownership Document</span>
                                        @if ($property->verification_document)
                                            <a href="{{ route('properties.verification_document', $property->id) }}"
                                                onclick="event.preventDefault(); window.openMediaModal(this.href, 'Ownership / Utility Bill')"
                                                class="text-xs font-bold text-[var(--to-deep)] hover:text-[var(--to-primary)] underline inline-flex items-center mt-0.5 cursor-pointer">
                                                View Submitted Bill
                                            </a>
                                        @else
                                            <span class="text-xs text-[var(--to-ink-muted)]">None</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Action Buttons Group -->
                            <div :class="viewMode === 'grid' ? 'flex flex-wrap items-center gap-2 pt-4 border-t border-[var(--to-border)]' : 'flex flex-wrap lg:flex-col xl:flex-row items-center gap-2 pt-4 lg:pt-0 lg:border-l lg:border-[var(--to-border)] lg:pl-6 shrink-0'">
                                @php
                                    $gallery = !empty($property->property_images)
                                        ? array_map(fn($img) => media_url($img), (array) $property->property_images)
                                        : ($property->property_image ? [media_url($property->property_image)] : []);
                                @endphp

                                @if (count($gallery) > 0)
                                    <button type="button"
                                        @click="$dispatch('open-photo-modal', { title: '{{ addslashes($property->title) }}', images: {{ json_encode($gallery) }} })"
                                        class="btn-clay-soft px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 cursor-pointer">
                                        <svg class="w-3.5 h-3.5 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span>Photos ({{ count($gallery) }})</span>
                                    </button>
                                @endif

                                @if ($property->property_video)
                                    <a href="{{ media_url($property->property_video) }}"
                                        onclick="event.preventDefault(); window.openMediaModal(this.href, '{{ addslashes($property->title) }} — Video Tour', 'video')"
                                        class="btn-clay-soft px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 cursor-pointer">
                                        <svg class="w-3.5 h-3.5 text-[var(--to-primary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Video Tour</span>
                                    </a>
                                @endif

                                <!-- Manage Rooms & Tenants Button -->
                                <button type="button"
                                    @click="$dispatch('open-manage-modal', { id: {{ $property->id }}, tab: 'rooms' })"
                                    class="btn-clay-dark px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 cursor-pointer">
                                    <svg class="w-3.5 h-3.5 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <span>Rooms &amp; Tenants ({{ $property->activeTenants->count() }})</span>
                                </button>

                                @if ($property->activeTenants->count() > 0)
                                    <button type="button"
                                        @click="$dispatch('open-manage-modal', { id: {{ $property->id }}, tab: 'ledger' })"
                                        class="btn-clay-primary px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                        </svg>
                                        <span>Rent Tracker</span>
                                    </button>
                                @endif

                                @php
                                    $propPendingCount = $property->rentalApplications->where('status', 'pending')->count();
                                @endphp
                                @if ($propPendingCount > 0)
                                    <button type="button"
                                        @click="$dispatch('open-manage-modal', { id: {{ $property->id }} })"
                                        class="px-3 py-2 rounded-xl text-xs font-extrabold text-amber-900 bg-amber-50 hover:bg-amber-100 border border-amber-300 transition-colors cursor-pointer">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 inline-block mr-1"></span>
                                        {{ $propPendingCount }} Pending
                                    </button>
                                @endif

                                <!-- Edit Listing Button -->
                                <a href="{{ route('landlord.properties.edit', $property->id) }}"
                                    class="btn-clay-soft p-2 rounded-xl text-xs font-bold cursor-pointer"
                                    title="Edit Listing" aria-label="Edit Listing">
                                    <svg class="w-4 h-4 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>

                                @if ($property->isArchived())
                                    <form action="{{ route('landlord.properties.restore', $property->id) }}" method="POST" class="inline"
                                        data-confirm="Restore and unarchive listing '{{ $property->title }}'?"
                                        data-confirm-title="Restore Listing"
                                        data-confirm-text="Restore Listing"
                                        data-confirm-tone="emerald">
                                        @csrf
                                        <button type="submit"
                                            class="px-3 py-2 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-800 hover:bg-emerald-100 border border-emerald-200 transition-colors cursor-pointer flex items-center gap-1"
                                            title="Restore Listing (Unarchive)">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                            </svg>
                                            <span>Restore</span>
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('landlord.properties.archive', $property->id) }}" method="POST" class="inline"
                                        data-confirm="You are about to archive '{{ $property->title }}'. It will be hidden from student search."
                                        data-confirm-title="Archive this listing?"
                                        data-confirm-text="Archive Listing"
                                        data-confirm-tone="amber">
                                        @csrf
                                        <button type="submit"
                                            class="px-3 py-2 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 hover:bg-amber-100 border border-amber-200 transition-colors cursor-pointer flex items-center gap-1"
                                            title="Archive Listing (Withdraw from search)">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                            </svg>
                                            <span>Archive</span>
                                        </button>
                                    </form>
                                @endif
                            </div>

                        </div>

                        <!-- Rejection Notice & Resubmit Action Box -->
                        @if ($property->status === 'rejected')
                            <div class="pt-4 border-t border-[var(--to-border)]">
                                <div class="px-4 py-3 bg-rose-50/70 border border-rose-200/80 border-l-4 border-l-rose-500 rounded-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                    <div class="flex items-start gap-2.5 min-w-0">
                                        <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 mt-0.5">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <span class="text-[11px] font-bold uppercase tracking-wider text-rose-700 block">
                                                Rejection Reason
                                            </span>
                                            <p class="text-xs text-rose-950 font-medium leading-relaxed mt-0.5 break-words">
                                                {{ $property->rejection_reason ?? 'Please upload a clearer proof of ownership.' }}
                                            </p>
                                        </div>
                                    </div>

                                    <button type="button"
                                        @click="resubmitModal = true; resubmitUrl = '{{ route('landlord.properties.resubmit', $property->id) }}'; propertyTitle = {{ json_encode($property->title) }}; currentReason = {{ json_encode($property->rejection_reason ?? '') }}"
                                        class="btn-clay-rose px-4 py-2 text-xs font-bold rounded-xl whitespace-nowrap self-start sm:self-center cursor-pointer shrink-0">
                                        Resubmit
                                    </button>
                                </div>
                            </div>
                        @endif

                    </article>
                @empty
                    <div class="card-clay p-12 text-center space-y-3">
                        <div class="w-14 h-14 rounded-2xl bg-[var(--to-ice)] text-[var(--to-deep)] border border-[var(--to-border-strong)] flex items-center justify-center mx-auto">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </div>
                        <h3 class="text-base font-extrabold text-[var(--to-ink)]">No properties registered yet</h3>
                        <p class="text-xs text-[var(--to-ink-muted)] max-w-sm mx-auto">
                            You have not listed any rental properties. Click the button below to register your first accommodation.
                        </p>
                        <div class="pt-2">
                            <a href="{{ route('landlord.properties.create') }}"
                                class="btn-clay-primary inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold rounded-xl">
                                <span>Register New Rental</span>
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>

        <!-- Resubmit Utility Bill Modal Popup (Signature Claymorphism + Top Wash) -->
        <div x-show="resubmitModal" x-cloak style="display: none;"
            @keydown.escape.window="resubmitModal = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[75] flex items-center justify-center bg-[#062C30]/55 backdrop-blur-md p-4">
            <div @click.away="resubmitModal = false"
                x-show="resubmitModal"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="card-clay relative rounded-[1.75rem] max-w-[420px] w-full overflow-hidden shadow-2xl">
                <!-- Subtle Teal Atmospheric Top Wash -->
                <div class="pointer-events-none absolute inset-x-0 top-0 h-28"
                    style="background: linear-gradient(180deg, rgba(15, 163, 168, 0.14) 0%, rgba(15, 163, 168, 0.04) 55%, transparent 100%);"></div>

                <!-- Floating Close Button -->
                <button type="button" @click="resubmitModal = false" aria-label="Close resubmit modal"
                    class="absolute top-4 right-4 z-10 w-8 h-8 rounded-full bg-white/80 hover:bg-[var(--to-well)] border border-[var(--to-border)]/70 text-[var(--to-ink-muted)] hover:text-[var(--to-deepest)] flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="relative px-7 pt-8 pb-7">
                    <!-- Centered Tinted Squircle Icon Badge -->
                    <div class="mx-auto mb-4 w-14 h-14 rounded-2xl bg-[var(--to-ice)] border border-[var(--to-border-strong)] text-[var(--to-deep)] flex items-center justify-center shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                    </div>

                    <div class="text-center">
                        <h3 class="text-lg font-extrabold tracking-tight text-[var(--to-ink)]">
                            Resubmit Listing
                        </h3>
                        <p class="mt-1 text-[13px] text-[var(--to-ink-secondary)]" x-text="propertyTitle"></p>
                    </div>

                    <div class="mt-4 p-3.5 bg-rose-50/90 border border-rose-200/80 rounded-2xl text-xs space-y-1">
                        <span class="font-bold text-rose-700 block text-[11px] uppercase tracking-wider">Rejection Reason</span>
                        <p class="text-rose-950 leading-relaxed" x-text="currentReason"></p>
                    </div>

                    <form :action="resubmitUrl" method="POST" enctype="multipart/form-data" class="mt-5 space-y-5">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[var(--to-ink-muted)] mb-1.5">
                                Proof of Ownership (PDF, JPG, PNG) <span class="text-rose-500">*</span>
                            </label>
                            <input type="file" name="verification_document" required accept=".pdf,.jpg,.jpeg,.png"
                                class="skeuo-well w-full text-xs text-[var(--to-ink-secondary)] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[var(--to-deep)] file:text-white hover:file:bg-[var(--to-deepest)] rounded-2xl p-1.5 cursor-pointer">
                            <span class="text-[11px] text-[var(--to-ink-muted)] mt-1.5 block">Ensure address and owner name are clearly legible.</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3 pt-1">
                            <button type="button" @click="resubmitModal = false"
                                class="btn-clay-soft py-2.5 px-4 text-xs font-bold rounded-xl cursor-pointer">
                                Cancel
                            </button>
                            <button type="submit"
                                class="btn-clay-primary py-2.5 px-4 text-xs font-bold rounded-xl cursor-pointer">
                                Resubmit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Property Photo Gallery Modal -->
        <div x-data="{
            open: false,
            title: '',
            images: [],
            activeIndex: 0,
            next() { if (this.images.length > 0) this.activeIndex = (this.activeIndex + 1) % this.images.length; },
            prev() { if (this.images.length > 0) this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length; }
        }" x-show="open" x-cloak
            @open-photo-modal.window="open = true; title = $event.detail.title; images = $event.detail.images; activeIndex = 0"
            @keydown.escape.window="open = false" @keydown.arrow-right.window="if(open) next()"
            @keydown.arrow-left.window="if(open) prev()" style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-[#062C30]/70 backdrop-blur-sm p-4">

            <div @click.away="open = false"
                class="bg-white rounded-3xl max-w-2xl w-full p-6 shadow-2xl border border-[var(--to-border)] space-y-4 max-h-[90vh] overflow-y-auto">

                <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-3">
                    <div>
                        <span class="text-[11px] font-bold text-[var(--to-deepest)] bg-[var(--to-ice)] px-2.5 py-0.5 rounded-full border border-[var(--to-border-strong)]">
                            Property Gallery
                        </span>
                        <h3 class="text-base font-extrabold text-[var(--to-ink)] mt-1" x-text="title"></h3>
                    </div>
                    <button type="button" @click="open = false" aria-label="Close gallery"
                        class="btn-clay-soft w-8 h-8 rounded-full flex items-center justify-center text-base font-bold cursor-pointer">&times;</button>
                </div>

                <div class="h-64 sm:h-80 bg-[#062C30] rounded-2xl overflow-hidden relative flex items-center justify-center border border-[var(--to-border)] group">
                    <template x-if="images && images.length > 0">
                        <img :src="images[activeIndex]" :alt="title" class="w-full h-full object-contain">
                    </template>
                    <template x-if="!images || images.length === 0">
                        <p class="text-xs text-[var(--to-aqua)]">No photos available.</p>
                    </template>

                    <button type="button" x-show="images && images.length > 1" @click="prev()" aria-label="Previous photo"
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-[var(--to-deepest)] flex items-center justify-center shadow transition-transform hover:scale-105 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <button type="button" x-show="images && images.length > 1" @click="next()" aria-label="Next photo"
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-[var(--to-deepest)] flex items-center justify-center shadow transition-transform hover:scale-105 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <template x-if="images && images.length > 1">
                        <div class="absolute bottom-3 right-3 bg-[#062C30]/85 text-white text-[11px] font-bold px-2.5 py-1 rounded-lg backdrop-blur-sm tabular-nums">
                            <span x-text="'Photo ' + (activeIndex + 1) + ' of ' + images.length"></span>
                        </div>
                    </template>
                </div>

                <template x-if="images && images.length > 1">
                    <div class="flex items-center gap-2 overflow-x-auto pb-1">
                        <template x-for="(imgUrl, idx) in images" :key="idx">
                            <button type="button" @click="activeIndex = idx"
                                :class="activeIndex === idx ? 'ring-2 ring-[var(--to-primary)] opacity-100' : 'opacity-60 hover:opacity-100'"
                                class="w-16 h-16 rounded-xl overflow-hidden border border-[var(--to-border)] shrink-0 transition-opacity cursor-pointer">
                                <img :src="imgUrl" class="w-full h-full object-cover" alt="Thumbnail">
                            </button>
                        </template>
                    </div>
                </template>

                <div class="pt-2 border-t border-[var(--to-border)] flex justify-end">
                    <button type="button" @click="open = false"
                        class="btn-clay-soft px-4 py-2 text-xs font-bold rounded-xl cursor-pointer">
                        Close
                    </button>
                </div>
            </div>
        </div>

        <!-- Manage Rooms & Tenants Modal -->
        <div x-data="{
                open: {{ session('open_room_modal') ? 'true' : 'false' }},
                activePropertyId: {{ session('open_room_modal') ?? 'null' }},
                modalTab: 'rooms',
                selectedMonth: '{{ $currentMonth }}'
            }" x-show="open" x-cloak
            @open-manage-modal.window="open = true; activePropertyId = $event.detail.id; modalTab = $event.detail.tab || 'rooms'"
            @keydown.escape.window="open = false" style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-[#062C30]/65 backdrop-blur-sm p-4">

            <div @click.away="open = false"
                class="bg-white rounded-3xl max-w-3xl w-full p-6 sm:p-7 shadow-2xl border border-[var(--to-border)] space-y-5 max-h-[90vh] overflow-y-auto">

                @foreach ($properties as $property)
                    @php
                        $sortedRooms = $property->rooms->sortBy('id')->values();
                        $initialCapsMap = $sortedRooms->mapWithKeys(fn($r) => [$r->id => (int) $r->capacity])->toArray();
                    @endphp
                    <div x-show="activePropertyId === {{ $property->id }}"
                        x-data='{
                            origCaps: @json($initialCapsMap),
                            draftCaps: @json($initialCapsMap),
                            get hasCapacityChanges() {
                                return Object.keys(this.origCaps).some(id => Number(this.draftCaps[id]) !== Number(this.origCaps[id]));
                            }
                        }'
                        class="space-y-5">

                        <!-- Modal Header -->
                        <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-3.5">
                            <div>
                                <span class="text-[11px] font-bold text-[var(--to-deepest)] bg-[var(--to-ice)] px-2.5 py-0.5 rounded-full border border-[var(--to-border-strong)]">
                                    Tenancy &amp; Room Allocation
                                </span>
                                <h3 class="text-base font-extrabold text-[var(--to-ink)] mt-1">{{ $property->title }}</h3>
                                <p class="text-xs text-[var(--to-ink-muted)]">{{ $property->address }}</p>
                            </div>
                            <button type="button" @click="open = false" aria-label="Close manage modal"
                                class="btn-clay-soft w-8 h-8 rounded-full flex items-center justify-center text-base font-bold cursor-pointer">&times;</button>
                        </div>

                        <!-- Modal Sub-Tabs -->
                        <div class="flex items-center gap-2 border-b border-[var(--to-border)] pb-3">
                            <button type="button" @click="modalTab = 'rooms'"
                                :class="modalTab === 'rooms' ? 'bg-[var(--to-deepest)] text-white shadow-xs' : 'bg-[var(--to-well)] text-[var(--to-ink-secondary)] hover:bg-[var(--to-ice)]'"
                                class="px-4 py-1.5 rounded-xl text-xs font-bold transition-colors cursor-pointer">
                                Rooms &amp; Tenants ({{ $property->activeTenants->count() }})
                            </button>
                            <button type="button" @click="modalTab = 'ledger'"
                                :class="modalTab === 'ledger' ? 'bg-[var(--to-primary)] text-white shadow-xs' : 'bg-[var(--to-well)] text-[var(--to-ink-secondary)] hover:bg-[var(--to-ice)]'"
                                class="px-4 py-1.5 rounded-xl text-xs font-bold transition-colors flex items-center gap-1.5 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                                <span>Rent Checklist</span>
                            </button>
                        </div>

                        <div x-show="modalTab === 'rooms'" class="space-y-5">

                            @php
                                $totalShares = $property->activeTenants->sum('share_count');
                                $totalTenants = $property->activeTenants->count();
                                $rentPerShare = $totalShares > 0 ? round($property->monthly_rent / $totalShares) : $property->monthly_rent;
                            @endphp
                            <div class="skeuo-well grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-[var(--to-border)] rounded-2xl text-xs">
                                <div class="p-3.5">
                                    <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Total House Rent</span>
                                    <p class="text-base font-extrabold text-[var(--to-deepest)] mt-0.5 tabular-nums">RM {{ number_format($property->monthly_rent, 0) }}<span class="text-xs font-normal text-[var(--to-ink-muted)]">/mo</span></p>
                                </div>
                                <div class="p-3.5">
                                    <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Current Active Tenants</span>
                                    <p class="text-base font-extrabold text-[var(--to-ink)] mt-0.5 tabular-nums">
                                        {{ $totalTenants }} Persons
                                        <span class="text-xs font-semibold text-[var(--to-deep)]">({{ $totalShares }} Total Shares)</span>
                                    </p>
                                </div>
                                <div class="p-3.5">
                                    <span class="text-[11px] font-bold text-[var(--to-deep)] block">Current Cost Per Normal Share</span>
                                    <p class="text-base font-extrabold text-[var(--to-deep)] mt-0.5 tabular-nums">
                                        ~RM {{ number_format($rentPerShare, 0) }}
                                        <span class="text-[11px] font-normal text-[var(--to-ink-muted)]">/person</span>
                                    </p>
                                </div>
                            </div>

                            @php
                                $propPendingApps = $property->rentalApplications->where('status', 'pending');
                            @endphp
                            @if ($propPendingApps->isNotEmpty())
                                <div class="p-4 bg-[var(--to-ice)]/65 border border-[var(--to-border-strong)] rounded-2xl space-y-3">
                                    <span class="text-xs font-extrabold text-[var(--to-deepest)] flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-[var(--to-primary)]"></span>
                                        <span>Pending Student Applications for This House ({{ $propPendingApps->count() }})</span>
                                    </span>

                                    <div class="space-y-2">
                                        @foreach ($propPendingApps as $app)
                                            <div class="p-3 bg-white border border-[var(--to-border)] rounded-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs">
                                                <div>
                                                    <div class="flex items-center gap-2 flex-wrap">
                                                        <p class="font-extrabold text-[var(--to-ink)]">{{ $app->student?->name }}</p>
                                                        <span class="text-[11px] font-bold text-[var(--to-deepest)] bg-[var(--to-ice)] px-2 py-0.5 rounded-full">
                                                            {{ $app->room?->room_name }}
                                                        </span>
                                                        @if ($app->is_private)
                                                            <span class="text-[10px] bg-amber-100 text-amber-900 px-1.5 py-0.5 rounded font-bold">Private</span>
                                                        @endif
                                                    </div>
                                                    <p class="text-[11px] text-[var(--to-ink-muted)] mt-0.5 tabular-nums">
                                                        Period: {{ $app->check_in_date?->format('d M Y') }} to {{ $app->check_out_date?->format('d M Y') }}
                                                        @if ($app->message)
                                                            &mdash; <i>"{{ $app->message }}"</i>
                                                        @endif
                                                    </p>
                                                </div>

                                                <div class="flex items-center gap-2">
                                                    <button type="button"
                                                        @click="$dispatch('open-reject-modal', { url: '{{ route('rental.applications.reject', $app->id) }}', student: {{ json_encode($app->student?->name ?? 'Student') }}, room: {{ json_encode($app->room?->room_name ?? 'Room') }} })"
                                                        class="px-2.5 py-1 text-rose-700 hover:text-rose-900 bg-rose-50 text-[11px] font-bold rounded-lg border border-rose-200 transition-colors cursor-pointer">
                                                        Decline
                                                    </button>

                                                    @if ($app->status === 'payment_submitted')
                                                        <button type="button"
                                                            @click="$dispatch('open-verify-deposit-modal', {
                                                                url: '{{ route('rental.applications.verify_deposit', $app->id) }}',
                                                                reject_url: '{{ route('rental.applications.reject_deposit', $app->id) }}',
                                                                student: {{ json_encode($app->student?->name ?? 'Student') }},
                                                                room: {{ json_encode($app->room?->room_name ?? 'Room') }},
                                                                deposit: '{{ number_format($app->deposit_amount, 2) }}',
                                                                receipt: {{ json_encode($app->deposit_receipt ? route('rental.applications.deposit_receipt', $app->id) : '') }},
                                                                receipt_is_image: {{ json_encode($app->deposit_receipt ? in_array(strtolower(pathinfo($app->deposit_receipt, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp']) : false) }},
                                                                paid_at: '{{ $app->deposit_paid_at ? $app->deposit_paid_at->format('d M Y, h:i A') : 'Recently' }}'
                                                            })"
                                                            class="btn-clay-primary px-3 py-1 text-[11px] font-bold rounded-lg cursor-pointer">
                                                            Verify Deposit
                                                        </button>
                                                    @else
                                                        <button type="button"
                                                            @click="$dispatch('open-contract-modal', {
                                                                url: '{{ route('rental.applications.offer', $app->id) }}',
                                                                student: {{ json_encode($app->student?->name ?? 'Student') }},
                                                                room: {{ json_encode($app->room?->room_name ?? 'Room') }},
                                                                property: {{ json_encode($property->title) }},
                                                                deposit: {{ (float) ($app->deposit_amount ?: ($app->room?->price ?: 200)) }},
                                                                rules: {{ json_encode($app->house_rules ?: ($property->house_rules ?: '')) }},
                                                                contract: {{ json_encode($app->contract_terms ?: '') }},
                                                                bank_name: {{ json_encode($property->bank_name ?: '') }},
                                                                bank_account: {{ json_encode($property->bank_account_number ?: '') }},
                                                                bank_holder: {{ json_encode($property->bank_account_holder ?: strtoupper(Auth::user()->name)) }},
                                                                duitnow_qr: {{ json_encode($property->duitnow_qr ? media_url($property->duitnow_qr) : '') }}
                                                            })"
                                                            class="btn-clay-dark px-3 py-1 text-[11px] font-bold rounded-lg cursor-pointer">
                                                            {{ $app->status === 'pending' ? 'Issue Contract' : 'Contract Terms' }}
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Add Custom Room -->
                            <form action="{{ route('rooms.store', $property->id) }}" method="POST"
                                class="skeuo-well p-3 rounded-2xl flex flex-col sm:flex-row items-center gap-2">
                                @csrf
                                <input type="text" name="room_name" required maxlength="100"
                                    placeholder="New Room Name (e.g., Guest Room)"
                                    class="flex-1 w-full text-xs text-[var(--to-ink)] bg-white rounded-xl border-[var(--to-border)] focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] py-2">
                                <input type="number" name="capacity" required min="1" max="6" value="2"
                                    title="Capacity (1-6)"
                                    class="w-24 text-xs text-[var(--to-ink)] bg-white rounded-xl border-[var(--to-border)] focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] py-2 tabular-nums">
                                <button type="submit"
                                    class="btn-clay-dark px-4 py-2 text-xs font-bold rounded-xl whitespace-nowrap cursor-pointer">
                                    + Add Custom Room
                                </button>
                            </form>

                            @if ($property->rooms->isEmpty())
                                <div class="p-6 bg-[var(--to-surface-tint)] border border-dashed border-[var(--to-border-strong)] rounded-2xl text-center space-y-3">
                                    <div class="w-11 h-11 rounded-xl bg-[var(--to-ice)] text-[var(--to-deep)] flex items-center justify-center mx-auto">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-extrabold text-[var(--to-ink)]">Rooms Unconfigured</h4>
                                        <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">This accommodation has {{ $property->room_count }} bedrooms registered. Click below to generate room slots automatically, or add a custom room above.</p>
                                    </div>
                                    <form action="{{ route('rooms.auto_generate', $property->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="btn-clay-primary px-4 py-2 text-xs font-bold rounded-xl cursor-pointer">
                                            Auto-Generate {{ $property->room_count }} Rooms
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="space-y-3">
                                    <h4 class="text-xs font-extrabold text-[var(--to-ink-secondary)]">Individual Room Allocation</h4>

                                    <div class="grid grid-cols-1 gap-3.5">
                                        @foreach ($sortedRooms as $room)
                                            <div class="p-4 bg-[var(--to-surface-tint)] border border-[var(--to-border)] rounded-2xl space-y-3">
                                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                                    <div class="flex items-center gap-2 flex-wrap">
                                                        <span class="font-extrabold text-xs text-[var(--to-ink)]">{{ $room->room_name }}</span>
                                                        @if ($room->is_private)
                                                            <span class="bg-amber-50 text-amber-900 border border-amber-200 text-[11px] font-bold px-2 py-0.5 rounded-full">
                                                                Private Room (Single Occupant)
                                                            </span>
                                                        @else
                                                            <div class="inline-flex items-center gap-1.5">
                                                                <span class="text-[11px] font-semibold text-[var(--to-ink-muted)]">
                                                                    {{ $room->activeTenants->count() }} /
                                                                </span>
                                                                <select x-model.number="draftCaps[{{ $room->id }}]"
                                                                    title="Change room max capacity (1-6)"
                                                                    class="text-[11px] font-bold text-[var(--to-deepest)] bg-white border border-[var(--to-border-strong)] rounded-lg py-0.5 pl-2 pr-6 focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] cursor-pointer tabular-nums">
                                                                    @for ($cap = 1; $cap <= 6; $cap++)
                                                                        <option value="{{ $cap }}"
                                                                            {{ $cap < $room->activeTenants->count() ? 'disabled' : '' }}>
                                                                            {{ $cap }} {{ $cap === 1 ? 'Occupant' : 'Occupants' }}
                                                                        </option>
                                                                    @endfor
                                                                </select>
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <div class="flex items-center gap-2">
                                                        <span class="text-xs font-bold tabular-nums {{ $room->vacancies_count > 0 ? 'text-[var(--to-deep)]' : 'text-[var(--to-ink-muted)]' }}">
                                                            {{ $room->vacancies_count > 0 ? $room->vacancies_count . ' Vacancies Available' : 'Full' }}
                                                        </span>

                                                        @if ($room->activeTenants->isEmpty())
                                                            <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" class="inline"
                                                                data-confirm="Delete '{{ $room->room_name }}' from this property's room inventory?"
                                                                data-confirm-title="Delete Room"
                                                                data-confirm-text="Delete Room"
                                                                data-confirm-tone="rose">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" title="Delete unoccupied room"
                                                                    class="p-1.5 rounded-lg text-rose-600 hover:text-rose-800 hover:bg-rose-50 border border-transparent hover:border-rose-200 transition-colors cursor-pointer">
                                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                    </svg>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="space-y-2">
                                                    @forelse ($room->activeTenants as $tenant)
                                                        <div class="flex items-center justify-between p-2.5 bg-white border border-[var(--to-border)] rounded-xl text-xs gap-2">
                                                            <div class="flex items-center gap-2.5 min-w-0">
                                                                <div class="w-7 h-7 rounded-full bg-[var(--to-deep)] text-white text-[10px] font-bold flex items-center justify-center shrink-0">
                                                                    {{ strtoupper(substr($tenant->student->name, 0, 2)) }}
                                                                </div>
                                                                <div class="min-w-0">
                                                                    <p class="font-bold text-[var(--to-ink)] leading-tight truncate">{{ $tenant->student->name }}</p>
                                                                    <p class="text-[11px] text-[var(--to-ink-muted)] truncate tabular-nums">
                                                                        {{ $tenant->student->email }} &mdash; Paying {{ $tenant->share_count }} Share{{ $tenant->share_count > 1 ? 's (~RM ' . number_format($tenant->share_count * $rentPerShare, 0) . ')' : '' }}
                                                                    </p>
                                                                </div>
                                                            </div>

                                                            <form action="{{ route('rooms.remove_tenant', $tenant->id) }}" method="POST"
                                                                data-confirm="Remove this student from the room? Their active occupancy will end."
                                                                data-confirm-title="Remove Tenant"
                                                                data-confirm-text="Remove Student"
                                                                data-confirm-tone="rose">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="text-[11px] font-bold text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 border border-rose-200 px-2.5 py-1 rounded-lg transition-colors cursor-pointer whitespace-nowrap">
                                                                    Checkout / Remove
                                                                </button>
                                                            </form>
                                                        </div>
                                                    @empty
                                                        <p class="text-xs text-[var(--to-ink-muted)] italic">No students currently assigned to this room.</p>
                                                    @endforelse
                                                </div>

                                                @if ($room->vacancies_count > 0)
                                                    <form action="{{ route('rooms.assign_tenant', $room->id) }}" method="POST"
                                                        x-data="studentPicker()"
                                                        @submit="if (!selectedId) { $event.preventDefault(); showError = true; }"
                                                        class="pt-2.5 border-t border-[var(--to-border)] space-y-1.5">
                                                        @csrf
                                                        <input type="hidden" name="user_id" :value="selectedId">

                                                        <div class="flex flex-col sm:flex-row items-center gap-2">
                                                            <!-- Searchable Student Combobox -->
                                                            <div class="relative flex-1 w-full" @click.away="open = false">
                                                                <div class="relative">
                                                                    <input type="text"
                                                                        x-model="query"
                                                                        @focus="open = true"
                                                                        @input="open = true; selectedId = ''; showError = false"
                                                                        placeholder="Type student name, matric ID, or email..."
                                                                        autocomplete="off"
                                                                        class="w-full text-xs text-[var(--to-ink)] bg-white rounded-xl border-[var(--to-border)] focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] py-2 pl-3 pr-8">
                                                                    <button type="button" x-show="query.length > 0" @click="clear()"
                                                                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-[var(--to-ink-muted)] hover:text-rose-600 text-sm font-bold cursor-pointer">&times;</button>
                                                                </div>

                                                                <!-- Filtered Results Dropdown -->
                                                                <div x-show="open" x-cloak
                                                                    class="absolute left-0 right-0 mt-1 bg-white border border-[var(--to-border-strong)] rounded-xl shadow-xl max-h-48 overflow-y-auto z-30 divide-y divide-[var(--to-border)]/50">
                                                                    <template x-for="st in filteredStudents" :key="st.id">
                                                                        <button type="button" @click="select(st)"
                                                                            class="w-full text-left px-3 py-2 hover:bg-[var(--to-ice)]/60 transition-colors cursor-pointer flex flex-col">
                                                                            <span class="text-xs font-bold text-[var(--to-deepest)]" x-text="st.name"></span>
                                                                            <span class="text-[11px] text-[var(--to-ink-muted)]" x-text="st.email + (st.student_id ? ' • ' + st.student_id : '')"></span>
                                                                        </button>
                                                                    </template>
                                                                    <div x-show="filteredStudents.length === 0" class="px-3 py-2.5 text-xs text-[var(--to-ink-muted)] italic">
                                                                        No matching registered student found.
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            @if ($room->activeTenants->isEmpty())
                                                                <label class="flex items-center gap-1.5 text-xs text-[var(--to-ink-secondary)] whitespace-nowrap cursor-pointer">
                                                                    <input type="checkbox" name="is_private" value="1"
                                                                        class="rounded border-[var(--to-border-strong)] text-[var(--to-primary)] focus:ring-[var(--to-primary)]">
                                                                    <span title="Occupies entire room alone, paying double share">Private Room</span>
                                                                </label>
                                                            @endif

                                                            <button type="submit"
                                                                class="btn-clay-primary w-full sm:w-auto px-3.5 py-2 text-xs font-bold rounded-xl whitespace-nowrap cursor-pointer">
                                                                + Assign Student
                                                            </button>
                                                        </div>
                                                        <p x-show="showError" x-cloak class="text-[11px] font-semibold text-rose-600">
                                                            Please select a registered student from the dropdown list.
                                                        </p>
                                                    </form>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                        </div><!-- End modalTab === 'rooms' -->

                        <!-- Monthly Rent Checklist Tab -->
                        <div x-show="modalTab === 'ledger'" class="space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[var(--to-border)] pb-3">
                                <h4 class="text-xs font-extrabold text-[var(--to-ink)]">
                                    Rent Checklist
                                </h4>
                                <div class="flex items-center gap-2">
                                    <label class="text-xs font-semibold text-[var(--to-ink-muted)]">Billing Month:</label>
                                    <select x-model="selectedMonth" class="skeuo-well text-xs font-bold text-[var(--to-ink)] rounded-xl py-1.5 px-3 focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                        @foreach ($billingMonths as $mKey => $mLabel)
                                            <option value="{{ $mKey }}" {{ $mKey === $currentMonth ? 'selected' : '' }}>
                                                {{ $mLabel }} {{ $mKey === $currentMonth ? '(Current)' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            @if ($property->activeTenants->isEmpty())
                                <div class="text-center py-8 bg-[var(--to-surface-tint)] border border-dashed border-[var(--to-border-strong)] rounded-2xl space-y-1">
                                    <p class="text-xs font-bold text-[var(--to-ink)]">No active tenants assigned to this property yet.</p>
                                    <p class="text-xs text-[var(--to-ink-muted)]">Tenant records will appear here automatically when students move in.</p>
                                </div>
                            @else
                                @foreach ($billingMonths as $mKey => $mLabel)
                                    <div x-show="selectedMonth === '{{ $mKey }}'" class="space-y-2.5">
                                        @foreach ($property->activeTenants as $tenant)
                                            @php
                                                $rec = $tenant->rentRecordForMonth($mKey);
                                                $isPaid = $rec && $rec->isPaid();
                                            @endphp
                                            <div class="p-3.5 bg-[var(--to-surface-tint)] border border-[var(--to-border)] rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                                <div class="flex items-center gap-3 min-w-0">
                                                    <div class="w-8 h-8 rounded-full bg-[var(--to-deep)] text-white text-xs font-bold flex items-center justify-center shrink-0">
                                                        {{ strtoupper(substr($tenant->student->name ?? 'S', 0, 2)) }}
                                                    </div>
                                                    <div class="min-w-0">
                                                        <div class="flex items-center gap-2 flex-wrap">
                                                            <strong class="text-[var(--to-ink)] font-bold text-sm truncate">{{ $tenant->student->name ?? 'Student' }}</strong>
                                                            <span class="text-[11px] font-bold text-[var(--to-deepest)] bg-[var(--to-ice)] border border-[var(--to-border-strong)] px-2 py-0.5 rounded-md">
                                                                {{ $tenant->room?->room_name ?? 'Room' }}
                                                            </span>
                                                        </div>
                                                        <p class="text-[11px] text-[var(--to-ink-muted)] mt-0.5 tabular-nums">
                                                            @if ($rec)
                                                                Cycle Amount: <strong class="text-[var(--to-ink)]">RM {{ number_format($rec->amount, 2) }}</strong>
                                                                @if ($isPaid)
                                                                    &mdash; Paid on {{ $rec->verified_at?->format('d M Y') ?? 'Recently' }}
                                                                @elseif ($rec->landlord_notes)
                                                                    &mdash; {{ $rec->landlord_notes }}
                                                                @endif
                                                            @else
                                                                <span class="italic">No billing cycle initialized for this month</span>
                                                            @endif
                                                        </p>
                                                    </div>
                                                </div>

                                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                                    @if (!$rec)
                                                        <span class="inline-flex items-center px-2.5 py-1 bg-white text-[var(--to-ink-muted)] border border-[var(--to-border)] text-xs font-medium rounded-lg">
                                                            Not Scheduled
                                                        </span>
                                                    @elseif ($isPaid)
                                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold rounded-lg">
                                                            <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                            </svg>
                                                            <span>Paid</span>
                                                        </span>

                                                        <form action="{{ route('rent.ledger.revert', $rec->id) }}" method="POST" class="inline">
                                                            @csrf
                                                            <button type="submit" title="Mark as Unpaid"
                                                                class="btn-clay-soft inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-lg cursor-pointer">
                                                                <span>Mark Unpaid</span>
                                                            </button>
                                                        </form>
                                                    @elseif ($rec->status === 'pending')
                                                        <span class="inline-flex items-center px-2.5 py-1 bg-amber-50 text-amber-900 border border-amber-200 text-xs font-bold rounded-lg">
                                                            Pending Verification
                                                        </span>
                                                        @if ($rec->receipt_slip || $rec->receipt_path)
                                                            <a href="{{ route('rent.ledger.receipt', $rec->id) }}"
                                                                onclick="event.preventDefault(); window.openMediaModal(this.href, 'Monthly Rent Receipt Slip')"
                                                                class="text-xs font-bold text-[var(--to-deep)] hover:underline cursor-pointer">
                                                                View Slip
                                                            </a>
                                                        @endif
                                                        <form action="{{ route('rent.ledger.verify', $rec->id) }}" method="POST" class="inline">
                                                            @csrf
                                                            <button type="submit"
                                                                class="btn-clay-primary inline-flex items-center gap-1 px-3 py-1 text-xs font-bold rounded-lg cursor-pointer">
                                                                <span>Verify Payment</span>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="inline-flex items-center px-2.5 py-1 bg-white text-[var(--to-ink-muted)] border border-[var(--to-border)] text-xs font-medium rounded-lg">
                                                            Unpaid
                                                        </span>

                                                        <form action="{{ route('rent.ledger.manual_paid') }}" method="POST" class="inline-flex items-center gap-1.5">
                                                            @csrf
                                                            <input type="hidden" name="room_tenant_id" value="{{ $tenant->id }}">
                                                            <input type="hidden" name="billing_month" value="{{ $mKey }}">
                                                            <input type="text" name="landlord_notes" maxlength="500" placeholder="Optional note..."
                                                                class="w-28 text-[11px] bg-white rounded-lg border-[var(--to-border)] py-1 px-2 focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                                            <button type="submit"
                                                                class="btn-clay-primary inline-flex items-center gap-1.5 px-3 py-1 text-xs font-bold rounded-lg cursor-pointer">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                                </svg>
                                                                <span>Mark as Paid</span>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            @endif
                        </div><!-- End modalTab === 'ledger' -->

                        <div class="pt-3 border-t border-[var(--to-border)] flex items-center justify-end gap-2.5">
                            <button type="button" @click="open = false"
                                class="btn-clay-soft px-4 py-2 text-xs font-bold rounded-xl cursor-pointer">
                                Close Window
                            </button>

                            <form x-show="hasCapacityChanges" x-cloak
                                action="{{ route('rooms.update_capacities', $property->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <template x-for="roomId in Object.keys(draftCaps)" :key="roomId">
                                    <input type="hidden" :name="'capacities[' + roomId + ']'" :value="draftCaps[roomId]">
                                </template>
                                <button type="submit"
                                    class="btn-clay-primary px-5 py-2 text-xs font-bold rounded-xl cursor-pointer">
                                    Save Changes
                                </button>
                            </form>
                        </div>

                    </div>
                @endforeach

            </div>
        </div>

        <!-- Offer Tenancy Contract & Set Deposit Modal -->
        <div x-data="{
                open: false,
                actionUrl: '',
                studentName: '',
                roomName: '',
                propertyTitle: '',
                depositAmount: '',
                houseRules: '',
                contractTerms: '',
                bankName: '',
                bankAccount: '',
                bankHolder: '',
                duitnowQr: '',
            }"
            @open-contract-modal.window="
                open = true;
                actionUrl = $event.detail.url;
                studentName = $event.detail.student;
                roomName = $event.detail.room;
                propertyTitle = $event.detail.property;
                depositAmount = $event.detail.deposit;
                houseRules = $event.detail.rules || '- Quiet hours observed from 11:00 PM to 7:00 AM daily.\n- Strictly no smoking or vaping inside the premises.\n- Visitors of opposite gender strictly prohibited in bedrooms.\n- Maintain cleanliness of common areas (kitchen, toilet, living room).\n- Lock all security gates upon entering or leaving.';
                contractTerms = $event.detail.contract || '';
                bankName = $event.detail.bank_name || '';
                bankAccount = $event.detail.bank_account || '';
                bankHolder = $event.detail.bank_holder || '';
                duitnowQr = $event.detail.duitnow_qr || '';
            "
            @keydown.escape.window="open = false"
            x-show="open" x-cloak style="display: none; z-index: 60;"
            class="fixed inset-0 flex items-center justify-center bg-[#062C30]/65 backdrop-blur-sm p-4">
            <div @click.away="open = false" class="bg-white rounded-3xl max-w-xl w-full p-6 shadow-2xl border border-[var(--to-border)] space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-3">
                    <div>
                        <span class="text-[11px] font-bold text-[var(--to-deepest)] bg-[var(--to-ice)] px-2.5 py-0.5 rounded-full border border-[var(--to-border-strong)]">
                            Digital Tenancy Agreement
                        </span>
                        <h3 class="text-base font-extrabold text-[var(--to-ink)] mt-1">
                            Issue Contract Offer &amp; Deposit Terms
                        </h3>
                    </div>
                    <button type="button" @click="open = false" aria-label="Close contract modal"
                        class="btn-clay-soft w-8 h-8 rounded-full flex items-center justify-center text-base font-bold cursor-pointer">&times;</button>
                </div>

                <form :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                    @csrf

                    <div class="skeuo-well p-3.5 rounded-2xl flex items-center justify-between gap-2">
                        <div>
                            <span class="text-[11px] text-[var(--to-ink-muted)] font-semibold block">Applicant</span>
                            <strong class="text-[var(--to-ink)] text-xs" x-text="studentName"></strong>
                        </div>
                        <div class="text-right">
                            <span class="text-[11px] text-[var(--to-ink-muted)] font-semibold block">Allocated Unit</span>
                            <span class="text-xs font-extrabold text-[var(--to-deepest)]" x-text="roomName + ' — ' + propertyTitle"></span>
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-[var(--to-ink)] mb-1.5">
                            Security Deposit Required (RM) *
                        </label>
                        <input type="number" step="0.01" min="0" name="deposit_amount" required x-model="depositAmount"
                            class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] font-bold tabular-nums"
                            placeholder="e.g. 200">
                        <p class="text-[11px] text-[var(--to-ink-muted)] mt-1">
                            Standard: 1 Month Rent or custom security bond. Forfeited if tenant vacates prematurely without 30-day notice.
                        </p>
                    </div>

                    <!-- Read-Only Standard Institutional Clauses Preview -->
                    <details class="rounded-2xl border border-[var(--to-border)] bg-[var(--to-surface-tint)] p-3.5 text-xs">
                        <summary class="font-bold text-[var(--to-deepest)] cursor-pointer select-none flex items-center justify-between">
                            <span>Preview Standard Institutional Agreement Clauses (Fixed / Non-Editable)</span>
                            <span class="text-[11px] font-semibold text-[var(--to-primary)]">Click to read</span>
                        </summary>
                        <div class="mt-2.5 pt-2.5 border-t border-[var(--to-border)] space-y-2 text-[11px] text-[var(--to-ink-secondary)] leading-relaxed">
                            <p><strong>1. The Parties &amp; 2. Demised Premises:</strong> Auto-populated with your verified Landlord identity, Student applicant details, property address, and allocated room.</p>
                            <p><strong>3. Duration &amp; 4. Rental Due Date:</strong> Fixed 6- or 12-month tenancy term as applied. Monthly rent is payable continuously every month (including semester breaks) by the 5th day of each calendar month.</p>
                            <p><strong>5. Security Deposit &amp; Early Termination:</strong> Deposit amount set above is held as security and refundable within 14 days after tenancy expiry subject to deductions for damages/unpaid utilities. Early move-out without 30 days' notice forfeits the deposit.</p>
                            <p><strong>6. House Rules &amp; Covenants:</strong> Uses your customizable rules below.</p>
                            <p><strong>7. Digital Acceptance:</strong> Both parties record digital institutional acceptance via the UiTM NR Portal.</p>
                        </div>
                    </details>

                    <div>
                        <label class="block font-bold text-[var(--to-ink)] mb-1.5">
                            House Rules &amp; Tenancy Covenants (Customizable)
                        </label>
                        <textarea name="house_rules" rows="4" x-model="houseRules"
                            placeholder="Write your specific house rules, quiet hours, visitor policy, or cleanliness standards..."
                            class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] font-mono"></textarea>
                        <p class="text-[11px] text-[var(--to-ink-muted)] mt-1">
                            The student must scroll, read, and tick electronic consent for these exact clauses before signing.
                        </p>
                    </div>

                    <div class="skeuo-well p-4 rounded-2xl space-y-3">
                        <span class="text-xs font-extrabold text-[var(--to-deepest)] block">
                            Bank Account Details for Deposit Transfer
                        </span>
                        @php
                            $contractMalaysianBanks = [
                                'Maybank / Maybank Islamic',
                                'CIMB Bank / CIMB Islamic',
                                'Public Bank / Public Islamic Bank',
                                'RHB Bank / RHB Islamic Bank',
                                'Hong Leong Bank / Hong Leong Islamic Bank',
                                'AmBank / AmBank Islamic',
                                'Bank Islam Malaysia',
                                'Bank Rakyat',
                                'Bank Simpanan Nasional (BSN)',
                                'Affin Bank / Affin Islamic Bank',
                                'Alliance Bank / Alliance Islamic Bank',
                                'Bank Muamalat Malaysia',
                                'Agrobank',
                                'MBSB Bank',
                                'UOB Malaysia',
                                'OCBC Bank Malaysia',
                                'HSBC Bank Malaysia',
                                'Standard Chartered Malaysia',
                                'GXBank',
                                'AEON Bank',
                                'Boost Bank',
                                "Touch 'n Go eWallet",
                            ];
                        @endphp
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            <div>
                                <label class="block text-[11px] font-semibold text-[var(--to-ink-secondary)] mb-1">Bank / eWallet Name</label>
                                <select name="bank_name" x-model="bankName"
                                    class="w-full text-xs text-[var(--to-ink)] bg-white rounded-xl border-[var(--to-border)] focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                    <option value="">Select Bank / eWallet...</option>
                                    <template x-if="bankName && !@js($contractMalaysianBanks).includes(bankName)">
                                        <option :value="bankName" x-text="bankName"></option>
                                    </template>
                                    @foreach ($contractMalaysianBanks as $bankOption)
                                        <option value="{{ $bankOption }}">{{ $bankOption }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-[var(--to-ink-secondary)] mb-1">Account Number</label>
                                <input type="text" name="bank_account_number" x-model="bankAccount" placeholder="e.g. 154012345678"
                                    class="w-full text-xs font-mono text-[var(--to-ink)] bg-white rounded-xl border-[var(--to-border)] focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)] tabular-nums">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-[var(--to-ink-secondary)] mb-1">Account Holder</label>
                                <input type="text" name="bank_account_holder" x-model="bankHolder" placeholder="e.g. ENCIK ROSLAN"
                                    class="w-full text-xs text-[var(--to-ink)] bg-white rounded-xl border-[var(--to-border)] focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                            </div>
                        </div>

                        <template x-if="duitnowQr">
                            <div class="p-2.5 bg-white border border-[var(--to-border-strong)] rounded-xl flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5">
                                    <img :src="duitnowQr" alt="Saved DuitNow QR" class="w-11 h-11 object-contain border border-[var(--to-border)] rounded-lg p-0.5 bg-white">
                                    <div>
                                        <span class="text-xs font-bold text-emerald-800 block">Saved DuitNow QR Active</span>
                                        <span class="text-[11px] text-[var(--to-ink-muted)]">Loaded from your property listing (upload below only if you want to replace).</span>
                                    </div>
                                </div>
                                <a :href="duitnowQr" @click.prevent="window.openMediaModal(duitnowQr, 'DuitNow QR Code', 'image')" class="text-[11px] font-bold text-[var(--to-primary)] hover:underline shrink-0 cursor-pointer">Preview</a>
                            </div>
                        </template>

                        <div>
                            <label class="block text-[11px] font-semibold text-[var(--to-ink-secondary)] mb-1"
                                x-text="duitnowQr ? 'Replace DuitNow QR Code (Optional)' : 'DuitNow QR Code (Optional Image)'"></label>
                            <input type="file" name="duitnow_qr" accept="image/*"
                                class="w-full text-xs text-[var(--to-ink-secondary)] file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-[var(--to-deep)] file:text-white hover:file:bg-[var(--to-deepest)] bg-white border border-[var(--to-border)] rounded-xl p-1 cursor-pointer">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-[var(--to-border)]">
                        <button type="button" @click="open = false" class="btn-clay-soft px-4 py-2 font-bold rounded-xl cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" class="btn-clay-primary px-5 py-2 font-bold rounded-xl cursor-pointer">
                            Send Agreement Offer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Verify Deposit Payment Receipt Modal -->
        <div x-data="{
                open: false,
                actionUrl: '',
                rejectUrl: '',
                studentName: '',
                roomName: '',
                depositAmount: '',
                receiptUrl: '',
                receiptIsImage: false,
                paidAt: '',
                rejectNotes: 'Transfer receipt was unreadable or funds were not received.',
                showConfirmModal: false,
                showRejectModal: false,
                submitting: false
            }"
            @open-verify-deposit-modal.window="
                open = true;
                showConfirmModal = false;
                showRejectModal = false;
                submitting = false;
                actionUrl = $event.detail.url;
                rejectUrl = $event.detail.reject_url;
                studentName = $event.detail.student;
                roomName = $event.detail.room;
                depositAmount = $event.detail.deposit;
                receiptUrl = $event.detail.receipt;
                receiptIsImage = Boolean($event.detail.receipt_is_image);
                paidAt = $event.detail.paid_at;
            "
            @keydown.escape.window="if (!submitting) { if (showConfirmModal) showConfirmModal = false; else if (showRejectModal) showRejectModal = false; else open = false; }"
            x-show="open" x-cloak style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-[#062C30]/65 backdrop-blur-sm p-4 overflow-y-auto">
            <div @click.away="if (!submitting && !showConfirmModal && !showRejectModal) open = false" class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-[var(--to-border)] space-y-4 max-h-[90vh] overflow-y-auto relative">
                <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-3">
                    <div>
                        <span class="text-[11px] font-bold text-emerald-900 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                            Deposit Payment Verification
                        </span>
                        <h3 class="text-base font-extrabold text-[var(--to-ink)] mt-1">
                            Verify Transfer Receipt &amp; Hand Over Room
                        </h3>
                    </div>
                    <button type="button" @click="open = false" :disabled="submitting" aria-label="Close verify modal"
                        class="btn-clay-soft w-8 h-8 rounded-full flex items-center justify-center text-base font-bold cursor-pointer">&times;</button>
                </div>

                <div class="space-y-4 text-xs">
                    <div class="skeuo-well p-3.5 rounded-2xl flex items-center justify-between">
                        <div>
                            <span class="text-[11px] text-[var(--to-ink-muted)] font-semibold block">Student</span>
                            <strong class="text-[var(--to-ink)]" x-text="studentName"></strong>
                            <p class="text-[11px] text-[var(--to-ink-muted)] tabular-nums" x-text="'Paid on: ' + paidAt"></p>
                        </div>
                        <div class="text-right">
                            <span class="text-[11px] text-[var(--to-ink-muted)] font-semibold block">Deposit Amount</span>
                            <strong class="text-base font-extrabold text-[var(--to-deepest)] tabular-nums" x-text="'RM ' + depositAmount"></strong>
                        </div>
                    </div>

                    <div>
                        <span class="text-xs font-bold text-[var(--to-ink)] block mb-1.5">Bank Transfer Receipt Slip</span>
                        <div class="skeuo-well border-dashed border-[var(--to-border-strong)] rounded-2xl p-3 text-center">
                            <template x-if="receiptUrl && receiptIsImage">
                                <a :href="receiptUrl" @click.prevent="window.openMediaModal(receiptUrl, 'Deposit Receipt Slip', 'image')" class="block group cursor-zoom-in">
                                    <img :src="receiptUrl" alt="Deposit Receipt" class="max-h-60 mx-auto rounded-lg shadow-sm object-contain group-hover:opacity-90 transition-opacity">
                                    <span class="text-xs text-[var(--to-deep)] font-bold mt-2 block hover:underline">Click to preview full image</span>
                                </a>
                            </template>
                            <template x-if="receiptUrl && !receiptIsImage">
                                <div class="py-6 space-y-2">
                                    <svg class="w-10 h-10 mx-auto text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                    <p class="font-bold text-[var(--to-ink)]">Official PDF Payment Document</p>
                                    <a :href="receiptUrl" @click.prevent="window.openMediaModal(receiptUrl, 'Official PDF Payment Document', 'iframe')" class="btn-clay-dark inline-block px-3.5 py-1.5 rounded-lg font-bold text-xs cursor-pointer">
                                        Preview PDF Receipt Slip
                                    </a>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-[var(--to-border)] flex flex-col sm:flex-row items-center justify-between gap-3">
                        <button type="button" @click="showRejectModal = true"
                            class="w-full sm:w-auto px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold rounded-xl border border-rose-200 transition-colors cursor-pointer text-xs">
                            Reject Slip
                        </button>

                        <button type="button" @click="showConfirmModal = true"
                            class="btn-clay-primary w-full sm:w-auto px-5 py-2.5 font-bold rounded-xl flex items-center justify-center gap-1.5 cursor-pointer text-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Confirm Deposit &amp; Assign Room</span>
                        </button>
                    </div>
                </div>

                <!-- Custom Confirmation Modal -->
                <div x-show="showConfirmModal" x-cloak style="display: none;"
                    class="fixed inset-0 z-60 flex items-center justify-center p-4 bg-[#062C30]/75 backdrop-blur-sm">
                    <div @click.away="if (!submitting) showConfirmModal = false"
                        class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-[var(--to-border)] space-y-5">

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-[var(--to-ice)] text-[var(--to-deep)] border border-[var(--to-border-strong)] flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-base font-extrabold text-[var(--to-ink)]">
                                    Confirm Deposit &amp; Hand Over Room
                                </h3>
                                <p class="text-xs text-[var(--to-ink-muted)] leading-relaxed">
                                    Are you sure you have received the funds in your account? This will officially activate the tenancy and assign the room.
                                </p>
                            </div>
                        </div>

                        <div class="skeuo-well p-4 rounded-2xl space-y-2 text-xs">
                            <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-2">
                                <span class="text-[var(--to-ink-muted)] font-medium">Student Tenant</span>
                                <strong class="text-[var(--to-ink)]" x-text="studentName"></strong>
                            </div>
                            <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-2">
                                <span class="text-[var(--to-ink-muted)] font-medium">Allocated Room</span>
                                <strong class="text-[var(--to-deepest)]" x-text="roomName"></strong>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[var(--to-ink-muted)] font-medium">Verified Deposit Amount</span>
                                <strong class="text-[var(--to-deep)] font-extrabold text-sm tabular-nums" x-text="'RM ' + depositAmount"></strong>
                            </div>
                        </div>

                        <form x-ref="confirmForm" :action="actionUrl" method="POST" class="space-y-4">
                            @csrf
                            <div class="flex items-center justify-end gap-3 pt-2 border-t border-[var(--to-border)]">
                                <button type="button" @click="showConfirmModal = false" :disabled="submitting"
                                    class="btn-clay-soft px-5 py-2.5 font-bold text-xs rounded-xl cursor-pointer">
                                    Cancel
                                </button>
                                <button type="button" @click="submitting = true; $refs.confirmForm.submit()" :disabled="submitting"
                                    :class="{'opacity-75 cursor-wait': submitting, 'cursor-pointer': !submitting}"
                                    class="btn-clay-primary px-6 py-2.5 font-bold text-xs rounded-xl flex items-center gap-2">
                                    <template x-if="submitting">
                                        <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </template>
                                    <template x-if="!submitting">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </template>
                                    <span x-text="submitting ? 'Activating Tenancy...' : 'Yes, Confirm & Activate'"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Custom Rejection Modal -->
                <div x-show="showRejectModal" x-cloak style="display: none;"
                    class="fixed inset-0 z-60 flex items-center justify-center p-4 bg-[#062C30]/75 backdrop-blur-sm">
                    <div @click.away="if (!submitting) showRejectModal = false"
                        class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-[var(--to-border)] space-y-4">

                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-700 border border-rose-200 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-base font-extrabold text-[var(--to-ink)]">
                                    Reject Payment Receipt
                                </h3>
                                <p class="text-xs text-[var(--to-ink-muted)] leading-relaxed">
                                    The student will be notified of this rejection and requested to re-upload a valid transfer slip.
                                </p>
                            </div>
                        </div>

                        <form x-ref="rejectForm" :action="rejectUrl" method="POST" class="space-y-4 text-xs">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">
                                    Reason for Rejection <span class="text-rose-600">*</span>
                                </label>
                                <textarea name="notes" x-model="rejectNotes" rows="3" required
                                    class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:border-rose-500 focus:ring-rose-500 p-3 leading-relaxed"
                                    placeholder="e.g. Transaction slip is blurry / Amount does not match / Bank reference unverified..."></textarea>
                            </div>

                            <div class="flex items-center justify-end gap-3 pt-2 border-t border-[var(--to-border)]">
                                <button type="button" @click="showRejectModal = false" :disabled="submitting"
                                    class="btn-clay-soft px-5 py-2.5 font-bold text-xs rounded-xl cursor-pointer">
                                    Cancel
                                </button>
                                <button type="button" @click="submitting = true; $refs.rejectForm.submit()" :disabled="submitting || !rejectNotes"
                                    :class="{'opacity-75 cursor-wait': submitting, 'hover:bg-rose-700 cursor-pointer': !submitting}"
                                    class="px-6 py-2.5 bg-rose-600 text-white font-bold text-xs rounded-xl shadow-md transition-colors flex items-center gap-2">
                                    <template x-if="submitting">
                                        <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </template>
                                    <span x-text="submitting ? 'Rejecting...' : 'Confirm Reject'"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>

        <!-- Decline Tenancy Application Modal -->
        <div x-data="{
                open: false,
                actionUrl: '',
                studentName: '',
                roomName: '',
                reason: 'Room slot is no longer available.',
                submitting: false
            }"
            @open-reject-modal.window="
                open = true;
                submitting = false;
                actionUrl = $event.detail.url;
                studentName = $event.detail.student || 'Student';
                roomName = $event.detail.room || 'Room';
                reason = 'Room slot is no longer available.';
            "
            @keydown.escape.window="if (!submitting) open = false"
            x-show="open" x-cloak style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-[#062C30]/65 backdrop-blur-sm p-4 overflow-y-auto">
            <div @click.away="if (!submitting) open = false"
                class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-[var(--to-border)] space-y-4">
                <div class="flex items-start justify-between gap-3 border-b border-[var(--to-border)] pb-3">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-rose-50 text-rose-700 border border-rose-200 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-[var(--to-ink)]">Decline Tenancy Application</h3>
                            <p class="text-[11px] text-[var(--to-ink-muted)] mt-0.5">
                                <span class="font-semibold text-[var(--to-ink-secondary)]" x-text="studentName"></span>
                                &middot;
                                <span x-text="roomName"></span>
                            </p>
                        </div>
                    </div>
                    <button type="button" @click="open = false" :disabled="submitting" aria-label="Close decline modal"
                        class="btn-clay-soft w-8 h-8 rounded-full flex items-center justify-center text-base font-bold cursor-pointer">&times;</button>
                </div>

                <form x-ref="declineAppForm" :action="actionUrl" method="POST" data-no-loader @submit="submitting = true" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-[var(--to-ink)] mb-1.5">
                            Reason for Declining <span class="text-rose-600">*</span>
                        </label>
                        <textarea name="landlord_notes" x-model="reason" rows="3" required
                            class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:border-rose-500 focus:ring-rose-500 p-3 leading-relaxed"
                            placeholder="Provide a brief reason for declining this student's application..."></textarea>
                        <p class="text-[11px] text-[var(--to-ink-muted)] mt-1.5">
                            The student will be notified immediately and this application will be marked as declined.
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-[var(--to-border)]">
                        <button type="button" @click="open = false" :disabled="submitting"
                            class="btn-clay-soft px-4 py-2 font-bold text-xs rounded-xl cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" :disabled="submitting || !reason.trim()"
                            :class="{'opacity-75 cursor-wait': submitting, 'hover:bg-rose-700 cursor-pointer': !submitting}"
                            class="px-5 py-2 bg-rose-600 text-white font-bold text-xs rounded-xl shadow-md transition-colors flex items-center gap-2">
                            <template x-if="submitting">
                                <svg class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </template>
                            <span x-text="submitting ? 'Declining...' : 'Confirm Decline'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @php
        $registeredStudentsPayload = $students->map(function ($s) {
            return [
                'id' => $s->id,
                'name' => $s->name,
                'email' => $s->email,
                'student_id' => $s->student_id ?? '',
            ];
        })->values();
    @endphp
    <script>
        window.__registeredStudents = @json($registeredStudentsPayload);

        function studentPicker() {
            return {
                open: false,
                query: '',
                selectedId: '',
                showError: false,
                get filteredStudents() {
                    const q = this.query.trim().toLowerCase();
                    if (!q) return window.__registeredStudents.slice(0, 30);
                    return window.__registeredStudents.filter(st =>
                        (st.name || '').toLowerCase().includes(q) ||
                        (st.email || '').toLowerCase().includes(q) ||
                        (st.student_id || '').toLowerCase().includes(q)
                    ).slice(0, 30);
                },
                select(st) {
                    this.selectedId = st.id;
                    this.query = `${st.name} (${st.email})`;
                    this.open = false;
                    this.showError = false;
                },
                clear() {
                    this.selectedId = '';
                    this.query = '';
                    this.open = true;
                }
            };
        }

        (function initLandlordCountdowns() {
            const pad = (n) => String(Math.max(0, n)).padStart(2, '0');

            function setFlipCard(card, nextVal, animate) {
                if (!card) return;
                const prevVal = card.dataset.currentVal;
                const topEl = card.querySelector('[data-flip-top]');
                const bottomEl = card.querySelector('[data-flip-bottom]');
                const leafTopEl = card.querySelector('[data-flip-leaf-top]');
                const leafBottomEl = card.querySelector('[data-flip-leaf-bottom]');

                if (!animate || prevVal === undefined) {
                    card.dataset.currentVal = nextVal;
                    if (topEl) topEl.textContent = nextVal;
                    if (bottomEl) bottomEl.textContent = nextVal;
                    if (leafTopEl) leafTopEl.textContent = nextVal;
                    if (leafBottomEl) leafBottomEl.textContent = nextVal;
                    return;
                }

                if (prevVal === nextVal) return;

                if (card._flipTimer) clearTimeout(card._flipTimer);
                card.classList.remove('is-flipping');

                if (topEl) topEl.textContent = nextVal;
                if (bottomEl) bottomEl.textContent = prevVal;
                if (leafTopEl) leafTopEl.textContent = prevVal;
                if (leafBottomEl) leafBottomEl.textContent = nextVal;

                void card.offsetWidth;
                card.classList.add('is-flipping');
                card.dataset.currentVal = nextVal;

                card._flipTimer = setTimeout(() => {
                    if (bottomEl) bottomEl.textContent = nextVal;
                    if (leafTopEl) leafTopEl.textContent = nextVal;
                    card.classList.remove('is-flipping');
                }, 500);
            }

            function updateCountdowns(animate) {
                const now = Date.now();
                document.querySelectorAll('[data-expiry-countdown]').forEach((el) => {
                    const target = Date.parse(el.getAttribute('data-expiry-countdown'));
                    if (!target) return;

                    const diffSec = Math.floor((target - now) / 1000);

                    if (diffSec <= 0) {
                        el.classList.remove('is-warning');
                        el.classList.add('is-critical');
                        const digitsWrap = el.querySelector('[data-countdown-digits]');
                        if (digitsWrap) {
                            digitsWrap.textContent = 'Expired — refresh page';
                        }
                        return;
                    }

                    const isCritical = diffSec <= 3600;
                    const isWarning = !isCritical && diffSec <= 6 * 3600;

                    el.classList.toggle('is-critical', isCritical);
                    el.classList.toggle('is-warning', isWarning);

                    const days = Math.floor(diffSec / 86400);
                    const hours = Math.floor((diffSec % 86400) / 3600);
                    const mins = Math.floor((diffSec % 3600) / 60);
                    const secs = diffSec % 60;

                    setFlipCard(el.querySelector('[data-flip-unit="days"]'), pad(days), animate);
                    setFlipCard(el.querySelector('[data-flip-unit="hours"]'), pad(hours), animate);
                    setFlipCard(el.querySelector('[data-flip-unit="mins"]'), pad(mins), animate);
                    setFlipCard(el.querySelector('[data-flip-unit="secs"]'), pad(secs), animate);
                });
            }

            updateCountdowns(false);
            setInterval(() => updateCountdowns(true), 1000);
        })();
    </script>
</x-app-layout>
