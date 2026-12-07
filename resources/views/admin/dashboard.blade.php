<x-app-layout>
    <div class="py-7 sm:py-8 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Teal Ocean Portal Header -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 sm:p-7 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="space-y-1.5 min-w-0">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                        Welcome back, {{ Auth::user()->name }}
                    </h1>
                    <p class="text-xs sm:text-sm text-[var(--to-ice)]/85 max-w-2xl leading-relaxed">
                        Monitor pending property verifications, landlord e-KYC reviews, and campus housing compliance at a glance.
                    </p>
                </div>

                <div class="shrink-0 flex items-center gap-3 self-start md:self-center print:hidden">
                    <a href="{{ route('admin.properties') }}"
                        class="btn-clay-primary inline-flex items-center gap-2.5 px-5 py-2.5 font-bold text-xs rounded-xl cursor-pointer whitespace-nowrap">
                        <span>Review Pending Queue</span>
                        <span class="bg-white/20 text-white text-[11px] px-2 py-0.5 rounded-full font-extrabold">
                            {{ $pendingCount }}
                        </span>
                    </a>
                </div>
            </section>

            @if($pendingManualKyc > 0)
                <section class="p-4 sm:p-5 rounded-2xl bg-amber-50 border border-amber-300 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 animate-enter">
                    <div class="flex items-center gap-3 text-xs text-amber-950">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 border border-amber-300 text-amber-800 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-extrabold text-sm text-amber-950">{{ $pendingManualKyc }} Manual e-KYC Request(s) Pending Review</p>
                            <p class="text-xs text-amber-800">Landlord submitted a manual identity photo awaiting protected Admin inspection.</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.landlords') }}"
                        class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs whitespace-nowrap shadow-xs transition-colors text-center">
                        Review Manual e-KYC &rarr;
                    </a>
                </section>
            @endif

            <!-- Operational KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Pending Queue Metric -->
                <div class="stagger-item card-clay rounded-2xl p-5 flex items-start justify-between gap-3" style="--stagger-index: 0;">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-amber-700">Pending Review</span>
                            @if ($pendingCount > 0)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">Action</span>
                            @endif
                        </div>
                        <div class="mt-2 flex items-baseline gap-1.5">
                            <span class="text-3xl font-extrabold text-[var(--to-deepest)] tracking-tight tabular-nums" data-count-up="{{ $pendingCount }}">{{ $pendingCount }}</span>
                            <span class="text-xs font-semibold text-[var(--to-ink-muted)]">Listings</span>
                        </div>
                        <p class="text-[11px] text-[var(--to-ink-muted)] mt-1">Awaiting ownership verification</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-100/90 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>

                <!-- Verified Properties Metric -->
                <div class="stagger-item card-clay rounded-2xl p-5 flex items-start justify-between gap-3" style="--stagger-index: 1;">
                    <div class="min-w-0">
                        <span class="text-xs font-bold text-emerald-700">Verified Units</span>
                        <div class="mt-2 flex items-baseline gap-1.5">
                            <span class="text-3xl font-extrabold text-[var(--to-deepest)] tracking-tight tabular-nums" data-count-up="{{ $verifiedCount }}">{{ $verifiedCount }}</span>
                            <span class="text-xs font-semibold text-[var(--to-ink-muted)]">Live</span>
                        </div>
                        <p class="text-[11px] text-[var(--to-ink-muted)] mt-1">Available on Student Directory</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-100/90 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>

                <!-- Landlords Count Metric -->
                <div class="stagger-item card-clay rounded-2xl p-5 flex items-start justify-between gap-3" style="--stagger-index: 2;">
                    <div class="min-w-0">
                        <span class="text-xs font-bold text-[var(--to-deep)]">Landlords</span>
                        <div class="mt-2 flex items-baseline gap-1.5">
                            <span class="text-3xl font-extrabold text-[var(--to-deepest)] tracking-tight tabular-nums" data-count-up="{{ $landlordCount }}">{{ $landlordCount }}</span>
                            <span class="text-xs font-semibold text-[var(--to-ink-muted)]">Users</span>
                        </div>
                        <p class="text-[11px] text-[var(--to-ink-muted)] mt-1">Active property owners</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-[var(--to-ice)] border border-[var(--to-border-strong)] text-[var(--to-deep)] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                        </svg>
                    </div>
                </div>

                <!-- Registered Students Metric -->
                <div class="stagger-item card-clay rounded-2xl p-5 flex items-start justify-between gap-3" style="--stagger-index: 3;">
                    <div class="min-w-0">
                        <span class="text-xs font-bold text-[var(--to-ink-secondary)]">Students</span>
                        <div class="mt-2 flex items-baseline gap-1.5">
                            <span class="text-3xl font-extrabold text-[var(--to-deepest)] tracking-tight tabular-nums" data-count-up="{{ $studentCount }}">{{ $studentCount }}</span>
                            <span class="text-xs font-semibold text-[var(--to-ink-muted)]">Enrolled</span>
                        </div>
                        <p class="text-[11px] text-[var(--to-ink-muted)] mt-1">Using accommodation finder</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-[var(--to-well)] border border-[var(--to-border)] text-[var(--to-deepest)] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Administrative Quick Links -->
            <section class="card-clay rounded-3xl p-5 animate-enter">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5">
                    <span class="text-xs font-bold text-[var(--to-ink-muted)]">
                        Administrative Quick Links
                    </span>
                    <a href="{{ route('admin.export.csv') }}" download data-no-loader
                        class="btn-clay-soft inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold text-[var(--to-deep)] hover:text-[var(--to-deepest)] transition-colors whitespace-nowrap print:hidden">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <span>Export Report (CSV)</span>
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <a href="{{ route('admin.properties') }}"
                        class="card-clay-interactive p-4 rounded-2xl bg-[var(--to-surface-tint)] border border-[var(--to-border)] hover:border-[var(--to-primary)] flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[var(--to-ice)] text-[var(--to-deep)] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-[var(--to-deepest)]">Verification Pipeline</p>
                            <p class="text-[11px] text-[var(--to-ink-muted)] mt-0.5 truncate">Validate ownership bills</p>
                        </div>
                    </a>

                    <a href="{{ route('admin.properties.all') }}"
                        class="card-clay-interactive p-4 rounded-2xl bg-[var(--to-surface-tint)] border border-[var(--to-border)] hover:border-[var(--to-primary)] flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[var(--to-ice)] text-[var(--to-deep)] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-[var(--to-deepest)]">Master Properties</p>
                            <p class="text-[11px] text-[var(--to-ink-muted)] mt-0.5 truncate">Browse all housing records</p>
                        </div>
                    </a>

                    <a href="{{ route('admin.landlords') }}"
                        class="card-clay-interactive p-4 rounded-2xl bg-[var(--to-surface-tint)] border border-[var(--to-border)] hover:border-[var(--to-primary)] flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[var(--to-ice)] text-[var(--to-deep)] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-[var(--to-deepest)]">Landlords Directory</p>
                            <p class="text-[11px] text-[var(--to-ink-muted)] mt-0.5 truncate">Manage property owners</p>
                        </div>
                    </a>

                    <a href="{{ route('chat.index') }}"
                        class="card-clay-interactive p-4 rounded-2xl bg-[var(--to-surface-tint)] border border-[var(--to-border)] hover:border-[var(--to-primary)] flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[var(--to-ice)] text-[var(--to-deep)] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-[var(--to-deepest)]">Direct Enquiries</p>
                            <p class="text-[11px] text-[var(--to-ink-muted)] mt-0.5 truncate">Communicate with users</p>
                        </div>
                    </a>
                </div>
            </section>

            <!-- Main Content Area: Split 68% / 32% Layout -->
            <div class="flex flex-col lg:flex-row gap-6 items-start animate-enter">

                <!-- Left Panel: Pending Verifications -->
                <div class="w-full lg:w-8/12 card-clay rounded-3xl overflow-hidden flex flex-col">
                    <div class="px-5 py-4 border-b border-[var(--to-border)] bg-[var(--to-surface-tint)] flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-extrabold text-[var(--to-deepest)]">
                                Pending Ownership Verifications
                            </h2>
                            <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">Submissions awaiting administrative approval</p>
                        </div>
                        <a href="{{ route('admin.properties') }}"
                            class="btn-clay-soft inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-[var(--to-deepest)] whitespace-nowrap">
                            <span>View All Queue</span>
                            <svg class="w-3.5 h-3.5 text-[var(--to-primary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>

                    <div class="overflow-x-auto w-full">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-[var(--to-well)]/70 text-[var(--to-ink-secondary)] border-b border-[var(--to-border)]">
                                <tr>
                                    <th class="py-3.5 px-5 font-bold">Property</th>
                                    <th class="py-3.5 px-4 font-bold">Landlord</th>
                                    <th class="py-3.5 px-4 font-bold">Rent</th>
                                    <th class="py-3.5 px-5 font-bold text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[var(--to-border)]/70 text-[var(--to-ink-secondary)]">
                                @forelse($recentPending as $prop)
                                    <tr class="hover:bg-[var(--to-surface-tint)] transition">
                                        <td class="py-3.5 px-5">
                                            <p class="font-bold text-[var(--to-deepest)]">{{ $prop->title }}</p>
                                            <p class="text-[var(--to-ink-muted)] text-[11px] mt-0.5">{{ $prop->address }}</p>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <p class="font-semibold text-[var(--to-deepest)]">{{ $prop->landlord->name }}</p>
                                            <p class="text-[var(--to-ink-muted)] text-[11px] mt-0.5">{{ $prop->landlord->phone_number }}</p>
                                        </td>
                                        <td class="py-3.5 px-4 font-extrabold text-[var(--to-deep)] whitespace-nowrap">
                                            RM {{ number_format($prop->monthly_rent, 0) }}/mo
                                        </td>
                                        <td class="py-3.5 px-5 text-right">
                                            <a href="{{ route('admin.properties') }}"
                                                class="btn-clay-dark px-3.5 py-2 rounded-xl text-xs font-bold inline-block">
                                                Review
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-10 text-center text-[var(--to-ink-muted)] text-xs">
                                            No listings currently awaiting verification in the queue.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right Panel: Recent Landlords -->
                <div class="w-full lg:w-4/12 card-clay rounded-3xl overflow-hidden flex flex-col">
                    <div class="px-5 py-4 border-b border-[var(--to-border)] bg-[var(--to-surface-tint)] flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-extrabold text-[var(--to-deepest)]">
                                Recent Landlords
                            </h2>
                            <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">Latest registered owners</p>
                        </div>
                        <a href="{{ route('admin.landlords') }}"
                            class="btn-clay-soft inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-[var(--to-deepest)] whitespace-nowrap">
                            <span>Directory</span>
                            <svg class="w-3.5 h-3.5 text-[var(--to-primary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>

                    <div class="p-5 flex flex-col">
                        <div class="divide-y divide-[var(--to-border)]/70">
                        @forelse($recentLandlords as $landlord)
                            <div class="py-3 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-[var(--to-ice)] border border-[var(--to-border-strong)] text-[var(--to-deepest)] font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($landlord->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-[var(--to-deepest)] truncate">{{ $landlord->name }}</p>
                                        <p class="text-[11px] text-[var(--to-ink-muted)] truncate">{{ $landlord->email }}</p>
                                    </div>
                                </div>
                                <span class="text-[11px] font-bold px-2.5 py-1 bg-[var(--to-well)] border border-[var(--to-border)] text-[var(--to-ink-secondary)] rounded-full shrink-0">
                                    {{ $landlord->properties_count }} unit(s)
                                </span>
                            </div>
                        @empty
                            <div class="p-6 text-center text-[var(--to-ink-muted)] text-xs">
                                No registered landlords yet.
                            </div>
                        @endforelse
                    </div>

                        <div class="skeuo-well mt-4 p-4 rounded-2xl text-xs text-[var(--to-ink-secondary)] leading-relaxed">
                            <span class="font-bold text-[var(--to-deepest)] block mb-1">Governance Policy</span>
                            All off-campus listings require utility bill validation before approval to safeguard UiTM students.
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <style>
        @media print {
            nav, aside, header, .print\:hidden {
                display: none !important;
            }
            body, .min-h-screen {
                background: #ffffff !important;
            }
            .hero-ocean {
                background: #062C30 !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .card-clay {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
                break-inside: avoid;
            }
        }
    </style>
</x-app-layout>
