<x-app-layout>
    <div x-data="{
        resubmitModal: false,
        resubmitUrl: '',
        propertyTitle: '',
        currentReason: '',
        manageModalOpen: false,
        activeManageProperty: null,
        activeFilter: 'all',
        searchQuery: '',
        viewMode: 'list'
    }" class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Standardized Portal Header -->
            <div
                class="bg-gradient-to-r from-purple-950 via-purple-900 to-indigo-950 border border-white/10 rounded-2xl shadow-md p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-purple-200 text-xs font-bold backdrop-blur-sm border border-white/10 mb-2">
                        <span>🏢</span>
                        <span class="tracking-wide uppercase">Landlord Management Portal</span>
                        <span class="text-purple-300 font-normal">&bull; Verified House Provider</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight">
                        My Listed Rental Properties
                    </h1>
                </div>

                <!-- Call-to-Action Button: Register New Property -->
                <div class="shrink-0 flex items-center space-x-3 self-start md:self-auto">
                    <a href="{{ route('landlord.properties.create') }}"
                        class="group inline-flex items-center space-x-2.5 px-5 py-2.5 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-purple-950 font-bold text-xs uppercase tracking-wider rounded-xl shadow-md shadow-amber-500/20 hover:shadow-lg hover:shadow-amber-500/30 transition-all duration-200 active:scale-95 cursor-pointer">
                        <div class="w-5 h-5 rounded-md bg-purple-950 text-amber-300 flex items-center justify-center font-black text-xs group-hover:rotate-90 transition-transform duration-200">
                            +
                        </div>
                        <span>Register New Property</span>
                    </a>
                </div>
            </div>

            <!-- Flash Notification Alerts (Disappears after 3 seconds) -->
            @if (session('success'))
                <div x-data="{ show: true }"
                    x-show="show"
                    x-transition:leave="transition ease-in duration-300 transform"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 -translate-y-2 scale-98"
                    x-init="setTimeout(() => show = false, 3000)"
                    class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl shadow-xs">
                    <p class="text-xs font-semibold text-emerald-800">{{ session('success') }}</p>
                </div>
            @endif
            @if (session('info'))
                <div x-data="{ show: true }"
                    x-show="show"
                    x-transition:leave="transition ease-in duration-300 transform"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 -translate-y-2 scale-98"
                    x-init="setTimeout(() => show = false, 3000)"
                    class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-xl shadow-xs">
                    <p class="text-xs font-semibold text-amber-800">{{ session('info') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div x-data="{ show: true }"
                    x-show="show"
                    x-transition:leave="transition ease-in duration-300 transform"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 -translate-y-2 scale-98"
                    x-init="setTimeout(() => show = false, 3000)"
                    class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-xl shadow-xs">
                    <p class="text-xs font-semibold text-rose-800">{{ session('error') }}</p>
                </div>
            @endif

            <!-- Action Required: Pending Room Applications Notification Banner -->
            @if (isset($pendingApplications) && $pendingApplications->isNotEmpty())
                <div class="bg-white rounded-2xl border-2 border-purple-200 shadow-sm p-5 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-purple-600"></span>
                            </span>
                            <h2 class="text-xs sm:text-sm font-black text-slate-800 uppercase tracking-wide">
                                Action Required: Pending Student Room Applications ({{ $pendingApplications->count() }})
                            </h2>
                        </div>
                        <span class="bg-purple-100 text-[#3b0764] text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border border-purple-200">
                            New Applicant Awaiting Offer
                        </span>
                    </div>

                    <div class="space-y-3">
                        @foreach ($pendingApplications as $app)
                            @php
                                $suggestedDeposit = $app->deposit_amount > 0 ? $app->deposit_amount : ($app->room?->price ?? (($app->room?->property?->monthly_rent ?? 0) / max(1, $app->room?->property?->room_count ?: 1)));
                            @endphp
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs hover:border-purple-300 transition">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <strong class="text-slate-800 font-extrabold">{{ $app->student?->name ?? 'Enrolled Student' }}</strong>
                                        <span class="text-[10px] font-bold text-purple-700 bg-purple-100 px-2 py-0.5 rounded-full">
                                            {{ $app->room?->room_name ?? 'Room' }} ({{ $app->is_private ? 'Private' : 'Shared' }})
                                        </span>
                                        <span class="text-[10px] font-semibold text-slate-500">
                                            in <strong>{{ $app->room?->property?->title }}</strong>
                                        </span>
                                        @if ($app->status === 'pending')
                                            <span class="bg-amber-100 text-amber-800 text-[10px] font-extrabold px-2 py-0.5 rounded-full">
                                                Pending Review
                                            </span>
                                        @elseif ($app->status === 'contract_offered')
                                            <span class="bg-purple-100 text-[#3b0764] text-[10px] font-extrabold px-2 py-0.5 rounded-full">
                                                Contract Offered • Awaiting Student Sign
                                            </span>
                                        @elseif ($app->status === 'awaiting_deposit')
                                            <span class="bg-blue-100 text-blue-800 text-[10px] font-extrabold px-2 py-0.5 rounded-full">
                                                Agreement Signed • Awaiting Deposit
                                            </span>
                                        @elseif ($app->status === 'payment_submitted')
                                            <span class="bg-emerald-100 text-emerald-800 text-[10px] font-extrabold px-2 py-0.5 rounded-full animate-pulse">
                                                Deposit Slip Uploaded • Verify
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-slate-500">
                                        Period: {{ $app->check_in_date ? $app->check_in_date->format('d M Y') : '-' }} &rarr; {{ $app->check_out_date ? $app->check_out_date->format('d M Y') : '-' }}
                                        @if ($app->message)
                                            &bull; <i>"{{ $app->message }}"</i>
                                        @endif
                                    </p>
                                </div>

                                <div class="flex items-center gap-2 self-start sm:self-center flex-shrink-0">
                                    <a href="{{ route('chat.start', ['receiverId' => $app->student_id, 'type' => 'property', 'ref_id' => $app->room?->property_id]) }}"
                                        class="px-3 py-1.5 bg-white hover:bg-slate-100 text-slate-700 font-bold text-xs rounded-xl border border-slate-200 transition">
                                        Chat
                                    </a>

                                    <button type="button"
                                        @click="$dispatch('open-reject-modal', { url: '{{ route('rental.applications.reject', $app->id) }}', student: {{ json_encode($app->student?->name ?? 'Student') }}, room: {{ json_encode($app->room?->room_name ?? 'Room') }} })"
                                        class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs rounded-xl border border-rose-200 transition cursor-pointer">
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
                                                receipt: {{ json_encode($app->deposit_receipt ? asset('storage/' . $app->deposit_receipt) : '') }},
                                                paid_at: {{ json_encode($app->deposit_paid_at ? $app->deposit_paid_at->format('d M Y, h:i A') : 'Recently') }}
                                            })"
                                            class="px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition cursor-pointer">
                                            Verify Deposit & Handover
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
                                                bank_holder: {{ json_encode($app->room?->property?->bank_account_holder ?? '') }}
                                            })"
                                            class="px-4 py-1.5 bg-[#3b0764] hover:bg-[#2e0550] text-white font-bold text-xs rounded-xl shadow transition flex items-center gap-1.5 cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            <span>{{ $app->status === 'pending' ? 'Review & Issue Contract' : 'Update Terms' }}</span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Identity Verification Status Alert -->
            @if (!Auth::user()->isIdentityVerified())
                <div class="bg-gradient-to-r from-amber-50 to-amber-100/70 border border-amber-300 p-5 rounded-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-xs">
                    <div class="flex items-center space-x-3.5">
                        <div class="w-10 h-10 rounded-xl bg-amber-400 text-amber-950 flex items-center justify-center font-bold text-lg shadow-xs flex-shrink-0">
                            🛡️
                        </div>
                        <div>
                            <div class="flex items-center space-x-2">
                                <h4 class="text-xs font-black uppercase tracking-wider text-amber-900">Identity Verification Required (e-KYC)</h4>
                                <span class="bg-amber-200 text-amber-950 text-[10px] font-bold px-2 py-0.5 rounded-full">One-Time Setup</span>
                            </div>
                            <p class="text-xs text-amber-800 mt-0.5">
                                Match your MyKad with a live webcam snapshot to unlock publishing rental accommodations for UiTM students.
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('landlord.ekyc') }}"
                        class="px-5 py-2.5 bg-purple-900 hover:bg-purple-950 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-xs transition whitespace-nowrap self-start sm:self-center">
                        Verify Identity Now &rarr;
                    </a>
                </div>
            @else
                <div class="bg-emerald-50 border border-emerald-200 px-4 py-2.5 rounded-2xl flex items-center justify-between text-xs">
                    <div class="flex items-center space-x-2 text-emerald-800 font-semibold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Biometric Identity Verified &bull; Official House Provider</span>
                    </div>
                    <span class="text-[11px] text-emerald-700 font-bold uppercase tracking-wider">URHP Authorized Landlord</span>
                </div>
            @endif

            <!-- Quick KPI Stats Bar -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-xs hover:border-purple-300 transition group">
                    <div class="flex items-center justify-between text-slate-500 mb-2">
                        <span class="text-xs font-semibold uppercase tracking-wider">Total Properties</span>
                        <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-900 flex items-center justify-center group-hover:scale-110 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                    </div>
                    <div class="flex items-baseline space-x-2">
                        <span class="text-3xl font-extrabold text-slate-900">{{ $stats['total'] ?? $properties->count() }}</span>
                        <span class="text-xs text-slate-500 font-medium">units registered</span>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-xs hover:border-emerald-300 transition group">
                    <div class="flex items-center justify-between text-slate-500 mb-2">
                        <span class="text-xs font-semibold uppercase tracking-wider">Verified & Live</span>
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center group-hover:scale-110 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="flex items-baseline space-x-2">
                        <span class="text-3xl font-extrabold text-emerald-600">{{ $stats['approved'] ?? 0 }}</span>
                        <span class="text-xs text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md font-semibold">Live for students</span>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-xs hover:border-amber-300 transition group">
                    <div class="flex items-center justify-between text-slate-500 mb-2">
                        <span class="text-xs font-semibold uppercase tracking-wider">Pending Approval</span>
                        <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center group-hover:scale-110 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="flex items-baseline space-x-2">
                        <span class="text-3xl font-extrabold text-amber-600">{{ $stats['pending'] ?? 0 }}</span>
                        <span class="text-xs text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md font-semibold">URHP Review</span>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-xs hover:border-indigo-300 transition group">
                    <div class="flex items-center justify-between text-slate-500 mb-2">
                        <span class="text-xs font-semibold uppercase tracking-wider">Active Tenants</span>
                        <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-900 flex items-center justify-center group-hover:scale-110 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                    </div>
                    <div class="flex items-baseline space-x-2">
                        <span class="text-3xl font-extrabold text-indigo-700">{{ $stats['total_tenants'] ?? 0 }}</span>
                        <span class="text-xs text-slate-500 font-medium">UiTM students</span>
                    </div>
                </div>
            </div>

            <!-- Management Controls: Search, Filter Tabs, and View Toggles -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

                    <!-- Filter Tabs -->
                    <div class="flex items-center space-x-2 overflow-x-auto pb-1 md:pb-0">
                        <button type="button" @click="activeFilter = 'all'"
                            :class="activeFilter === 'all' ? 'bg-purple-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer whitespace-nowrap">
                            All Properties <span class="ml-1 opacity-80">({{ $properties->count() }})</span>
                        </button>
                        <button type="button" @click="activeFilter = 'verified'"
                            :class="activeFilter === 'verified' ? 'bg-purple-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer whitespace-nowrap">
                            Verified & Live <span class="ml-1 text-emerald-500 font-extrabold">({{ $stats['approved'] ?? 0 }})</span>
                        </button>
                        <button type="button" @click="activeFilter = 'pending'"
                            :class="activeFilter === 'pending' ? 'bg-purple-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer whitespace-nowrap">
                            Pending Approval <span class="ml-1 text-amber-500 font-extrabold">({{ $stats['pending'] ?? 0 }})</span>
                        </button>
                        @if(($stats['rejected'] ?? 0) > 0)
                            <button type="button" @click="activeFilter = 'rejected'"
                                :class="activeFilter === 'rejected' ? 'bg-purple-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'"
                                class="px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer whitespace-nowrap">
                                Needs Action <span class="ml-1 text-rose-500 font-extrabold">({{ $stats['rejected'] }})</span>
                            </button>
                        @endif
                    </div>

                    <!-- Search & View Toggle -->
                    <div class="flex items-center space-x-3 w-full md:w-auto">
                        <!-- Search input -->
                        <div class="relative flex-1 md:w-80">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input type="text" x-model="searchQuery" placeholder="Search by title, taman, or address..."
                                class="w-full pl-10 pr-4 py-2 bg-slate-50 hover:bg-white focus:bg-white border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-purple-700 focus:border-transparent transition">
                        </div>

                        <!-- Grid vs List View Toggle -->
                        <div class="flex items-center bg-slate-100 p-1 rounded-xl border border-slate-200 shrink-0">
                            <button type="button" @click="viewMode = 'list'"
                                :class="viewMode === 'list' ? 'bg-white shadow-xs text-purple-900' : 'text-slate-500 hover:text-slate-900'"
                                class="p-1.5 rounded-lg transition cursor-pointer" title="List View">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                            </button>
                            <button type="button" @click="viewMode = 'grid'"
                                :class="viewMode === 'grid' ? 'bg-white shadow-xs text-purple-900' : 'text-slate-500 hover:text-slate-900'"
                                class="p-1.5 rounded-lg transition cursor-pointer" title="Grid View">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Properties Container (Full-Width Responsive List / Grid) -->
            <div :class="viewMode === 'grid' ? 'grid grid-cols-1 md:grid-cols-2 gap-4' : 'space-y-4'">
                @forelse($properties as $property)
                    @php
                        $titleSearch = strtolower($property->title . ' ' . $property->address);
                        $propStatus = $property->status;
                    @endphp
                    <div x-show="(activeFilter === 'all' || activeFilter === '{{ $propStatus }}') && (!searchQuery || '{{ addslashes($titleSearch) }}'.includes(searchQuery.toLowerCase()))"
                        class="bg-white rounded-2xl border {{ $property->status === 'rejected' ? 'border-rose-300' : 'border-slate-200/90' }} shadow-xs hover:border-purple-300 hover:shadow-md transition-all duration-200 p-6 space-y-4">

                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">

                            <!-- Left: Property Details & Badges -->
                            <div class="space-y-3.5 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base sm:text-lg font-bold text-slate-900">{{ $property->title }}</h3>

                                    @if ($property->isArchived())
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-200 text-slate-800 border border-slate-300">
                                            📦 Archived (Hidden from Search)
                                        </span>
                                    @elseif ($property->status === 'verified')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-300">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                            Verified & Live
                                        </span>
                                    @elseif($property->status === 'pending')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-300">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5 animate-pulse"></span>
                                            Pending Verification
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-800 border border-rose-300">
                                            Rejected by URHP
                                        </span>
                                    @endif

                                    @if ($property->gender_preference)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $property->gender_preference === 'Female Only' ? 'bg-pink-50 text-pink-700 border border-pink-200' : ($property->gender_preference === 'Male Only' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-purple-50 text-purple-700 border border-purple-200') }}">
                                            {{ $property->gender_preference }}
                                        </span>
                                    @endif

                                    @if ($property->activeTenants->count() > 0)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-900 border border-purple-200">
                                            ⭐ {{ $property->activeTenants->count() }} Students Staying
                                        </span>
                                    @endif
                                </div>

                                <!-- Physical Address -->
                                <div class="flex items-center text-xs text-slate-500">
                                    <svg class="w-4 h-4 text-slate-400 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span class="truncate">{{ $property->address }}</span>
                                </div>

                                <!-- Key Specs Badges -->
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-1">
                                    <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                                        <span class="block text-[11px] text-slate-500 font-semibold uppercase">Monthly Rent</span>
                                        <span class="text-base font-extrabold text-[#3b0764]">RM {{ number_format($property->monthly_rent, 0) }}</span>
                                    </div>
                                    <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                                        <span class="block text-[11px] text-slate-500 font-semibold uppercase">Rooms & Furnishing</span>
                                        <span class="text-xs font-bold text-slate-800">{{ $property->room_count }} Rooms &bull; {{ $property->furnishing }}</span>
                                    </div>
                                    <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                                        <span class="block text-[11px] text-slate-500 font-semibold uppercase">Distance</span>
                                        <span class="text-xs font-bold text-slate-800">{{ $property->distance_km }} KM to Campus</span>
                                    </div>
                                    <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                                        <span class="block text-[11px] text-slate-500 font-semibold uppercase">Ownership Document</span>
                                        @if ($property->verification_document)
                                            <a href="{{ asset('storage/' . $property->verification_document) }}" target="_blank"
                                                class="text-xs font-bold text-purple-700 hover:text-purple-900 underline flex items-center mt-0.5">
                                                View Submitted Bill
                                            </a>
                                        @else
                                            <span class="text-xs text-slate-400">None</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Action Buttons Group -->
                            <div class="flex flex-wrap lg:flex-col xl:flex-row items-center gap-2 pt-4 lg:pt-0 lg:border-l lg:border-slate-100 lg:pl-6 shrink-0">
                                @php
                                    $gallery = !empty($property->property_images)
                                        ? array_map(
                                            fn($img) => asset('storage/' . $img),
                                            (array) $property->property_images,
                                        )
                                        : ($property->property_image
                                            ? [asset('storage/' . $property->property_image)]
                                            : []);
                                @endphp

                                @if (count($gallery) > 0)
                                    <button type="button"
                                        @click="$dispatch('open-photo-modal', { title: '{{ addslashes($property->title) }}', images: {{ json_encode($gallery) }} })"
                                        class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-purple-50 text-purple-900 hover:bg-purple-100 border border-purple-200 transition flex items-center space-x-1.5 cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span>Photos ({{ count($gallery) }})</span>
                                    </button>
                                @endif

                                @if ($property->property_video)
                                    <a href="{{ asset('storage/' . $property->property_video) }}" target="_blank"
                                        class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-800 hover:bg-emerald-100 border border-emerald-200 transition flex items-center space-x-1.5 cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                    class="px-3.5 py-2 rounded-xl text-xs font-bold {{ $property->activeTenants->count() > 0 ? 'bg-purple-900 hover:bg-purple-950 text-white ring-2 ring-purple-600/30' : 'bg-slate-900 hover:bg-purple-950 text-white' }} shadow-xs transition flex items-center space-x-1.5 cursor-pointer">
                                    <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <span>Rooms & Tenants ({{ $property->activeTenants->count() }})</span>
                                </button>

                                @if ($property->activeTenants->count() > 0)
                                    <button type="button"
                                        @click="$dispatch('open-manage-modal', { id: {{ $property->id }}, tab: 'ledger' })"
                                        class="px-3.5 py-2 rounded-xl text-xs font-bold bg-emerald-700 hover:bg-emerald-800 text-white shadow-xs transition flex items-center space-x-1.5 cursor-pointer">
                                        <svg class="w-3.5 h-3.5 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                        class="px-3 py-2 rounded-xl text-xs font-extrabold text-amber-800 bg-amber-50 hover:bg-amber-100 border border-amber-300 transition animate-pulse cursor-pointer">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 inline-block mr-1"></span>
                                        {{ $propPendingCount }} Pending
                                    </button>
                                @endif

                                <!-- Edit Listing Button (UC007) -->
                                <a href="{{ route('landlord.properties.edit', $property->id) }}"
                                    class="px-3 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-200 transition cursor-pointer"
                                    title="Edit Listing">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>

                                @if ($property->isArchived())
                                    <!-- Restore Listing Button (UC008 Alternative) -->
                                    <form action="{{ route('landlord.properties.restore', $property->id) }}" method="POST" class="inline" onsubmit="return confirm('Restore and unarchive listing \'{{ addslashes($property->title) }}\'?');">
                                        @csrf
                                        <button type="submit"
                                            class="px-3 py-2 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition cursor-pointer flex items-center gap-1"
                                            title="Restore Listing (Unarchive)">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                            </svg>
                                            <span>Restore</span>
                                        </button>
                                    </form>
                                @else
                                    <!-- Archive Listing Button (UC008) -->
                                    <form action="{{ route('landlord.properties.archive', $property->id) }}" method="POST" class="inline" onsubmit="return confirm('Archive listing \'{{ addslashes($property->title) }}\'? It will be hidden from student search while preserving all tenancy records.');">
                                        @csrf
                                        <button type="submit"
                                            class="px-3 py-2 rounded-xl text-xs font-semibold bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 transition cursor-pointer flex items-center gap-1"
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
                            <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div class="space-y-1">
                                    <span class="text-[10px] font-black uppercase tracking-wider text-rose-700 block">
                                        URHP Rejection Reason
                                    </span>
                                    <p class="text-xs text-rose-900 font-medium leading-relaxed">
                                        {{ $property->rejection_reason ?? 'Please provide a clearer proof of ownership utility bill.' }}
                                    </p>
                                </div>

                                <button type="button"
                                    @click="resubmitModal = true; resubmitUrl = '{{ route('landlord.properties.resubmit', $property->id) }}'; propertyTitle = {{ json_encode($property->title) }}; currentReason = {{ json_encode($property->rejection_reason ?? '') }}"
                                    class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-xs transition whitespace-nowrap self-start sm:self-center cursor-pointer">
                                    Re-upload & Resubmit
                                </button>
                            </div>
                        @endif

                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-900 flex items-center justify-center mx-auto text-xl">
                            🏡
                        </div>
                        <h3 class="text-sm font-bold text-slate-800">No properties registered yet</h3>
                        <p class="text-xs text-slate-500 max-w-sm mx-auto">
                            You haven't listed any rental properties. Click the button below to register your first accommodation.
                        </p>
                        <div class="pt-2">
                            <a href="{{ route('landlord.properties.create') }}"
                                class="inline-flex items-center space-x-2 px-5 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow-sm transition">
                                <span>+ Register New Rental</span>
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>

        <!-- Resubmit Utility Bill Modal Popup (Alpine.js) -->
        <div x-show="resubmitModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
            <div @click.away="resubmitModal = false"
                class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wide">
                        Re-upload Proof of Ownership
                    </h3>
                    <button type="button" @click="resubmitModal = false"
                        class="text-slate-400 hover:text-slate-600 text-lg font-bold cursor-pointer">&times;</button>
                </div>

                <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs space-y-1">
                    <span class="font-bold text-amber-800 block text-[10px] uppercase">Previous Rejection Feedback:</span>
                    <p class="text-amber-900 leading-relaxed" x-text="currentReason"></p>
                </div>

                <form :action="resubmitUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                            New Utility Bill / Document (PDF, JPG, PNG) *
                        </label>
                        <input type="file" name="verification_document" required accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 border border-slate-200 rounded-xl p-1">
                        <span class="text-[10px] text-slate-400 mt-1 block">Please ensure the house address and owner name are sharp and clearly legible.</span>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="resubmitModal = false"
                            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-5 py-2 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow transition cursor-pointer">
                            Resubmit to URHP Queue
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Property Photo Gallery Modal (With Next / Prev Arrows & Keyboard Navigation) -->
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
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">

            <div @click.away="open = false"
                class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">

                <!-- Modal Header -->
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-purple-700 bg-purple-50 px-2 py-0.5 rounded border border-purple-200">
                            Property Gallery
                        </span>
                        <h3 class="text-sm font-black text-slate-800 mt-1" x-text="title"></h3>
                    </div>
                    <button type="button" @click="open = false"
                        class="text-slate-400 hover:text-slate-600 text-2xl font-bold p-1 leading-none cursor-pointer">&times;</button>
                </div>

                <!-- Main Photo Display with Navigation Arrows -->
                <div class="h-64 sm:h-80 bg-slate-900 rounded-xl overflow-hidden relative flex items-center justify-center border border-slate-200 group">
                    <template x-if="images && images.length > 0">
                        <img :src="images[activeIndex]" :alt="title" class="w-full h-full object-contain">
                    </template>
                    <template x-if="!images || images.length === 0">
                        <p class="text-xs text-slate-400">No photos available.</p>
                    </template>

                    <!-- Navigation Arrow: Previous (Left) -->
                    <button type="button" x-show="images && images.length > 1" @click="prev()"
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/60 hover:bg-black/90 text-white flex items-center justify-center backdrop-blur-sm shadow transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <!-- Navigation Arrow: Next (Right) -->
                    <button type="button" x-show="images && images.length > 1" @click="next()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/60 hover:bg-black/90 text-white flex items-center justify-center backdrop-blur-sm shadow transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <!-- Photo Counter Indicator -->
                    <template x-if="images && images.length > 1">
                        <div class="absolute bottom-3 right-3 bg-black/75 text-white text-[11px] font-bold px-2.5 py-1 rounded-lg backdrop-blur-sm">
                            <span x-text="'Photo ' + (activeIndex + 1) + ' of ' + images.length"></span>
                        </div>
                    </template>
                </div>

                <!-- Thumbnails Gallery Strip -->
                <template x-if="images && images.length > 1">
                    <div class="flex items-center gap-2 overflow-x-auto pb-1">
                        <template x-for="(imgUrl, idx) in images" :key="idx">
                            <button type="button" @click="activeIndex = idx"
                                :class="activeIndex === idx ? 'ring-2 ring-[#3b0764] opacity-100 scale-105' : 'opacity-60 hover:opacity-100'"
                                class="w-16 h-16 rounded-lg overflow-hidden border border-slate-200 flex-shrink-0 transition transform cursor-pointer">
                                <img :src="imgUrl" class="w-full h-full object-cover">
                            </button>
                        </template>
                    </div>
                </template>

                <!-- Modal Footer -->
                <div class="pt-2 border-t border-slate-100 flex justify-end">
                    <button type="button" @click="open = false"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition cursor-pointer">
                        Close
                    </button>
                </div>
            </div>
        </div>

        <!-- Manage Rooms & Tenants Modal (Self-Contained & Protected) -->
        <div x-data="{ open: false, activePropertyId: null, modalTab: 'rooms', selectedMonth: '{{ $currentMonth }}' }" x-show="open" x-cloak
            @open-manage-modal.window="open = true; activePropertyId = $event.detail.id; modalTab = $event.detail.tab || 'rooms'"
            @keydown.escape.window="open = false" style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">

            <div @click.away="open = false"
                class="bg-white rounded-2xl max-w-3xl w-full p-6 sm:p-7 shadow-2xl space-y-5 max-h-[90vh] overflow-y-auto">

                @foreach ($properties as $property)
                    <div x-show="activePropertyId === {{ $property->id }}" class="space-y-5">

                        <!-- Modal Header -->
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-purple-700 bg-purple-50 px-2 py-0.5 rounded border border-purple-200">
                                    Tenancy & Room Allocation
                                </span>
                                <h3 class="text-base font-black text-slate-800 mt-1">{{ $property->title }}</h3>
                                <p class="text-xs text-slate-400">{{ $property->address }}</p>
                            </div>
                            <button type="button" @click="open = false"
                                class="text-slate-400 hover:text-slate-600 text-2xl font-bold p-1 leading-none cursor-pointer">&times;</button>
                        </div>

                        <!-- Modal Sub-Tabs (Rooms vs Rent Tracker) -->
                        <div class="flex items-center gap-2 border-b border-slate-200 pb-2">
                            <button type="button" @click="modalTab = 'rooms'"
                                :class="modalTab === 'rooms' ? 'bg-[#3b0764] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                class="px-4 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer">
                                Rooms & Tenants ({{ $property->activeTenants->count() }})
                            </button>
                            <button type="button" @click="modalTab = 'ledger'"
                                :class="modalTab === 'ledger' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                class="px-4 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                                <span>Rent Checklist</span>
                            </button>
                        </div>

                        <div x-show="modalTab === 'rooms'" class="space-y-5">

                        <!-- Dynamic Rent Split Ledger Notice -->
                        @php
                            $totalShares = $property->activeTenants->sum('share_count');
                            $totalTenants = $property->activeTenants->count();
                            $rentPerShare = $totalShares > 0 ? round($property->monthly_rent / $totalShares) : $property->monthly_rent;
                        @endphp
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase block">Total House Rent</span>
                                <p class="text-base font-black text-[#3b0764] mt-0.5">RM {{ number_format($property->monthly_rent, 0) }}<span class="text-[11px] font-normal text-slate-500">/mo</span></p>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase block">Current Active Tenants</span>
                                <p class="text-base font-black text-slate-800 mt-0.5">
                                    {{ $totalTenants }} Persons
                                    <span class="text-xs font-semibold text-purple-700">({{ $totalShares }} Total Shares)</span>
                                </p>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-emerald-800 uppercase block">Current Cost Per Normal Share</span>
                                <p class="text-base font-black text-emerald-700 mt-0.5">
                                    ~RM {{ number_format($rentPerShare, 0) }}
                                    <span class="text-[10px] font-normal text-slate-500">/person</span>
                                </p>
                            </div>
                        </div>

                        @php
                            $propPendingApps = $property->rentalApplications->where('status', 'pending');
                        @endphp
                        @if ($propPendingApps->isNotEmpty())
                            <div class="p-4 bg-purple-50/70 border border-purple-200 rounded-xl space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-black uppercase tracking-wide text-purple-900 flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-purple-600 animate-ping"></span>
                                        <span>Pending Student Applications for This House ({{ $propPendingApps->count() }})</span>
                                    </span>
                                </div>

                                <div class="space-y-2">
                                    @foreach ($propPendingApps as $app)
                                        <div class="p-3 bg-white border border-purple-100 rounded-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs shadow-xs">
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <p class="font-extrabold text-slate-800">{{ $app->student?->name }}</p>
                                                    <span class="text-[10px] font-bold text-purple-700 bg-purple-100 px-2 py-0.5 rounded-full">
                                                        {{ $app->room?->room_name }}
                                                    </span>
                                                    @if ($app->is_private)
                                                        <span class="text-[10px] bg-amber-100 text-amber-800 px-1.5 py-0.5 rounded font-bold uppercase">Private</span>
                                                    @endif
                                                </div>
                                                <p class="text-[11px] text-slate-500 mt-0.5">
                                                    Period: {{ $app->check_in_date?->format('d M Y') }} &rarr; {{ $app->check_out_date?->format('d M Y') }}
                                                    @if ($app->message)
                                                        &bull; <i>"{{ $app->message }}"</i>
                                                    @endif
                                                </p>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                <button type="button"
                                                    @click="$dispatch('open-reject-modal', { url: '{{ route('rental.applications.reject', $app->id) }}', student: {{ json_encode($app->student?->name ?? 'Student') }}, room: {{ json_encode($app->room?->room_name ?? 'Room') }} })"
                                                    class="px-2.5 py-1 text-rose-600 hover:text-rose-800 bg-rose-50 text-[11px] font-bold rounded-lg border border-rose-200 transition cursor-pointer">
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
                                                            receipt: '{{ $app->deposit_receipt ? asset('storage/' . $app->deposit_receipt) : '' }}',
                                                            paid_at: '{{ $app->deposit_paid_at ? $app->deposit_paid_at->format('d M Y, h:i A') : 'Recently' }}'
                                                        })"
                                                        class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold rounded-lg shadow-xs transition cursor-pointer">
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
                                                            bank_holder: {{ json_encode($property->bank_account_holder ?: '') }}
                                                        })"
                                                        class="px-3 py-1 bg-[#3b0764] hover:bg-[#2e0550] text-white text-[11px] font-bold rounded-lg shadow-xs transition cursor-pointer">
                                                        {{ $app->status === 'pending' ? 'Issue Contract' : 'Contract Terms' }}
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Add Custom Room (UC012.1 — available regardless of existing room count) -->
                        <form action="{{ route('rooms.store', $property->id) }}" method="POST"
                            class="p-3 bg-slate-50 border border-slate-200 rounded-xl flex flex-col sm:flex-row items-center gap-2">
                            @csrf
                            <input type="text" name="room_name" required maxlength="100"
                                placeholder="New Room Name (e.g., Guest Room)"
                                class="flex-1 w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 py-1.5">
                            <input type="number" name="capacity" required min="1" max="6" value="2"
                                title="Capacity (1-6)"
                                class="w-24 text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 py-1.5">
                            <button type="submit"
                                class="px-3.5 py-1.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl transition whitespace-nowrap cursor-pointer">
                                + Add Custom Room
                            </button>
                        </form>

                        <!-- Auto-Generate Rooms Button If No Rooms Configured -->
                        @if ($property->rooms->isEmpty())
                            <div class="p-6 bg-purple-50/50 border border-purple-200 rounded-2xl text-center space-y-3">
                                <div class="w-10 h-10 rounded-full bg-purple-100 text-[#3b0764] flex items-center justify-center mx-auto">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-slate-800 uppercase">Rooms Unconfigured</h4>
                                    <p class="text-xs text-slate-500 mt-0.5">This accommodation has {{ $property->room_count }} bedrooms registered. Click below to generate room slots automatically, or add a custom room above.</p>
                                </div>
                                <form action="{{ route('rooms.auto_generate', $property->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="px-4 py-2 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow-xs transition cursor-pointer">
                                        Auto-Generate {{ $property->room_count }} Rooms
                                    </button>
                                </form>
                            </div>
                        @else
                            <!-- Room List Breakdown -->
                            <div class="space-y-4">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <h4 class="text-xs font-black uppercase tracking-wider text-slate-400">Individual Room Allocation</h4>
                                </div>

                                <div class="grid grid-cols-1 gap-4">
                                    @foreach ($property->rooms as $room)
                                        <div class="p-4 bg-white border border-slate-200 rounded-xl shadow-xs space-y-3">
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center gap-2">
                                                    <span class="font-extrabold text-xs text-slate-800">{{ $room->room_name }}</span>
                                                    @if ($room->is_private)
                                                        <span class="bg-amber-100 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">
                                                            Private Room (Single Occupant)
                                                        </span>
                                                    @else
                                                        <span class="bg-slate-100 text-slate-700 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                                            Capacity: {{ $room->activeTenants->count() }} / {{ $room->capacity }} Occupants
                                                        </span>
                                                    @endif
                                                </div>

                                                <span class="text-[11px] font-semibold {{ $room->vacancies_count > 0 ? 'text-emerald-700 font-bold' : 'text-slate-400' }}">
                                                    {{ $room->vacancies_count > 0 ? $room->vacancies_count . ' Vacancies Available' : 'Full' }}
                                                </span>
                                            </div>

                                            <!-- Tenants currently assigned in this room -->
                                            <div class="space-y-2">
                                                @forelse ($room->activeTenants as $tenant)
                                                    <div class="flex items-center justify-between p-2.5 bg-slate-50 border border-slate-100 rounded-lg text-xs">
                                                        <div class="flex items-center gap-2.5">
                                                            <div class="w-7 h-7 rounded-full bg-[#3b0764] text-white text-[10px] font-bold flex items-center justify-center">
                                                                {{ strtoupper(substr($tenant->student->name, 0, 2)) }}
                                                            </div>
                                                            <div>
                                                                <p class="font-bold text-slate-800 leading-tight">{{ $tenant->student->name }}</p>
                                                                <p class="text-[10px] text-slate-400">
                                                                    {{ $tenant->student->email }} &bull; Paying {{ $tenant->share_count }}
                                                                    Share{{ $tenant->share_count > 1 ? 's (~RM ' . number_format($tenant->share_count * $rentPerShare, 0) . ')' : '' }}
                                                                </p>
                                                            </div>
                                                        </div>

                                                        <!-- Remove Student Button -->
                                                        <form action="{{ route('rooms.remove_tenant', $tenant->id) }}" method="POST"
                                                            onsubmit="return confirm('Remove student from this room?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="text-[10px] font-bold text-rose-600 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 px-2.5 py-1 rounded transition cursor-pointer">
                                                                Checkout / Remove
                                                            </button>
                                                        </form>
                                                    </div>
                                                @empty
                                                    <p class="text-[11px] text-slate-400 italic">No students currently assigned to this room.</p>
                                                @endforelse
                                            </div>

                                            <!-- Assign Student Form (If Room Not Full) -->
                                            @if ($room->vacancies_count > 0)
                                                <form action="{{ route('rooms.assign_tenant', $room->id) }}" method="POST"
                                                    class="pt-2 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-2">
                                                    @csrf
                                                    <select name="user_id" required
                                                        class="flex-1 w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 py-1.5">
                                                        <option value="">-- Select Registered Student --</option>
                                                        @foreach ($students as $student)
                                                            <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->email }})</option>
                                                        @endforeach
                                                    </select>

                                                    @if ($room->activeTenants->isEmpty())
                                                        <label class="flex items-center gap-1.5 text-[11px] text-slate-600 whitespace-nowrap cursor-pointer">
                                                            <input type="checkbox" name="is_private" value="1"
                                                                class="rounded border-slate-300 text-purple-600 focus:ring-purple-500">
                                                            <span title="Occupies entire room alone, paying double share">Private Room (Conquer)</span>
                                                        </label>
                                                    @endif

                                                    <button type="submit"
                                                        class="w-full sm:w-auto px-3 py-1.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl transition whitespace-nowrap cursor-pointer">
                                                        + Assign Student
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        </div><!-- End modalTab === 'rooms' -->

                        <!-- Monthly Rent Checklist Tab (Landlord Internal Reference) -->
                        <div x-show="modalTab === 'ledger'" class="space-y-4">
                            <!-- Top Bar with Month Selector Dropdown -->
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                <h4 class="text-xs font-bold uppercase text-slate-800 tracking-wider">
                                    Rent Checklist
                                </h4>
                                <div class="flex items-center gap-2">
                                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-wide">Billing Month:</label>
                                    <select x-model="selectedMonth" class="text-xs font-semibold rounded-lg border-slate-300 bg-white py-1.5 px-3 focus:ring-purple-600 focus:border-purple-600 shadow-2xs">
                                        @foreach ($billingMonths as $mKey => $mLabel)
                                            <option value="{{ $mKey }}" {{ $mKey === $currentMonth ? 'selected' : '' }}>
                                                {{ $mLabel }} {{ $mKey === $currentMonth ? '(Current)' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            @if ($property->activeTenants->isEmpty())
                                <div class="text-center py-8 bg-slate-50 border border-dashed border-slate-200 rounded-xl space-y-1">
                                    <p class="text-xs font-bold text-slate-600">No active tenants assigned to this property yet.</p>
                                    <p class="text-[11px] text-slate-400">Tenant records will appear here automatically when students move in.</p>
                                </div>
                            @else
                                <!-- Dynamic month-by-month reactive panels -->
                                @foreach ($billingMonths as $mKey => $mLabel)
                                    <div x-show="selectedMonth === '{{ $mKey }}'" class="space-y-2.5">
                                        @foreach ($property->activeTenants as $tenant)
                                            @php
                                                $rec = $tenant->rentRecordForMonth($mKey);
                                                $isPaid = $rec && $rec->isPaid();
                                            @endphp
                                            <div class="p-3 bg-white border border-slate-200/90 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs hover:border-slate-300 transition shadow-2xs">
                                                <div class="flex items-center gap-3 min-w-0">
                                                    <div class="w-8 h-8 rounded-full bg-[#3b0764] text-white text-xs font-bold flex items-center justify-center flex-shrink-0">
                                                        {{ strtoupper(substr($tenant->student->name ?? 'S', 0, 2)) }}
                                                    </div>
                                                    <div class="min-w-0">
                                                        <div class="flex items-center gap-2 flex-wrap">
                                                            <strong class="text-slate-800 font-bold text-sm truncate">{{ $tenant->student->name ?? 'Student' }}</strong>
                                                            <span class="text-[10px] font-semibold text-purple-700 bg-purple-50 border border-purple-200 px-2 py-0.5 rounded-md">
                                                                {{ $tenant->room?->room_name ?? 'Room' }}
                                                            </span>
                                                        </div>
                                                        <p class="text-[11px] text-slate-500 mt-0.5">
                                                            @if ($rec)
                                                                Cycle Amount: <strong class="text-slate-700">RM {{ number_format($rec->amount, 2) }}</strong>
                                                                @if ($isPaid)
                                                                    <span class="text-slate-400">&bull;</span>
                                                                    <span class="text-slate-500">Paid on {{ $rec->verified_at?->format('d M Y') ?? 'Recently' }}</span>
                                                                @elseif ($rec->landlord_notes)
                                                                    <span class="text-slate-400">&bull;</span>
                                                                    <span class="text-slate-500">{{ $rec->landlord_notes }}</span>
                                                                @endif
                                                            @else
                                                                <span class="text-slate-400 italic">No billing cycle initialized for this month</span>
                                                            @endif
                                                        </p>
                                                    </div>
                                                </div>

                                                <div class="flex items-center gap-2 flex-shrink-0">
                                                    @if (!$rec)
                                                        <span class="inline-flex items-center px-2.5 py-1 bg-slate-50 text-slate-400 border border-slate-200 text-xs font-medium rounded-lg">
                                                            Not Scheduled
                                                        </span>
                                                    @elseif ($isPaid)
                                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-xs font-bold rounded-lg">
                                                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                            </svg>
                                                            <span>Paid</span>
                                                        </span>

                                                        <form action="{{ route('rent.ledger.revert', $rec->id) }}" method="POST" class="inline">
                                                            @csrf
                                                            <button type="submit"
                                                                title="Mark as Unpaid"
                                                                class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition active:scale-95 cursor-pointer">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                                </svg>
                                                                <span>Mark Unpaid</span>
                                                            </button>
                                                        </form>
                                                    @elseif ($rec->status === 'pending')
                                                        <span class="inline-flex items-center px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-xs font-medium rounded-lg">
                                                            Pending Verification
                                                        </span>
                                                        @if ($rec->receipt_path)
                                                            <a href="{{ asset('storage/' . $rec->receipt_path) }}" target="_blank"
                                                                class="text-[11px] font-bold text-[#3b0764] hover:underline">
                                                                View Slip
                                                            </a>
                                                        @endif
                                                        <form action="{{ route('rent.ledger.verify', $rec->id) }}" method="POST" class="inline">
                                                            @csrf
                                                            <button type="submit"
                                                                class="inline-flex items-center gap-1 px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-xs transition cursor-pointer">
                                                                <span>Verify Payment</span>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="inline-flex items-center px-2.5 py-1 bg-slate-100 text-slate-500 text-xs font-medium rounded-lg">
                                                            Unpaid
                                                        </span>

                                                        <form action="{{ route('rent.ledger.manual_paid') }}" method="POST" class="inline-flex items-center gap-1.5">
                                                            @csrf
                                                            <input type="hidden" name="room_tenant_id" value="{{ $tenant->id }}">
                                                            <input type="hidden" name="billing_month" value="{{ $mKey }}">
                                                            <input type="text" name="landlord_notes" maxlength="500" placeholder="Optional note..."
                                                                class="w-28 text-[11px] rounded-lg border-slate-300 py-1 px-2 focus:ring-emerald-600 focus:border-emerald-600">
                                                            <button type="submit"
                                                                class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs font-semibold rounded-lg shadow-xs transition cursor-pointer">
                                                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

                        <div class="pt-3 border-t border-slate-100 flex justify-end">
                            <button type="button" @click="open = false"
                                class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition cursor-pointer">
                                Close Window
                            </button>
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
            "
            @keydown.escape.window="open = false"
            x-show="open" x-cloak style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 overflow-y-auto">
            <div @click.away="open = false" class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl space-y-4 my-8">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-purple-700 bg-purple-50 px-2 py-0.5 rounded border border-purple-200">
                            Digital Tenancy Agreement
                        </span>
                        <h3 class="text-sm font-black text-slate-800 mt-1">
                            Issue Contract Offer & Deposit Terms
                        </h3>
                    </div>
                    <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 text-lg font-bold cursor-pointer">&times;</button>
                </div>

                <form :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                    @csrf

                    <!-- Recipient & Room Banner -->
                    <div class="p-3 bg-purple-50/60 rounded-xl border border-purple-100 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase block">Applicant</span>
                            <strong class="text-slate-900 text-xs" x-text="studentName"></strong>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] text-slate-400 font-bold uppercase block">Allocated Unit</span>
                            <span class="text-xs font-black text-[#3b0764]" x-text="roomName + ' • ' + propertyTitle"></span>
                        </div>
                    </div>

                    <!-- Security Deposit Amount -->
                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">
                            Security Deposit Required (RM) *
                        </label>
                        <input type="number" step="0.01" min="0" name="deposit_amount" required x-model="depositAmount"
                            class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 font-bold"
                            placeholder="e.g. 200">
                        <p class="text-[10px] text-slate-400 mt-1">
                            Standard: 1 Month Rent or custom security bond. Forfeited if tenant vacates prematurely without 30-day notice.
                        </p>
                    </div>

                    <!-- Custom House Rules & Agreement Conditions -->
                    <div>
                        <label class="block font-bold text-slate-700 uppercase mb-1">
                            House Rules & Tenancy Covenants (Customizable)
                        </label>
                        <textarea name="house_rules" rows="4" x-model="houseRules"
                            placeholder="Write your specific house rules, quiet hours, visitor policy, or cleanliness standards..."
                            class="w-full text-xs rounded-xl border-slate-300 focus:ring-purple-600 focus:border-purple-600 font-mono"></textarea>
                        <p class="text-[10px] text-slate-400 mt-1">
                            The student must scroll, read, and tick electronic consent for these exact clauses before signing.
                        </p>
                    </div>

                    <!-- Landlord Bank Payment Details -->
                    <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl space-y-3">
                        <span class="text-[10px] font-bold text-slate-600 uppercase tracking-wider block">
                            Bank Account Details for Deposit Transfer
                        </span>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Bank Name</label>
                                <input type="text" name="bank_name" x-model="bankName" placeholder="e.g. Maybank, CIMB"
                                    class="w-full text-xs rounded-lg border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Account Number</label>
                                <input type="text" name="bank_account_number" x-model="bankAccount" placeholder="e.g. 154012345678"
                                    class="w-full text-xs rounded-lg border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Account Holder</label>
                                <input type="text" name="bank_account_holder" x-model="bankHolder" placeholder="e.g. Roslan Ahmad"
                                    class="w-full text-xs rounded-lg border-slate-300 focus:ring-purple-600 focus:border-purple-600">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">DuitNow QR Code (Optional Image)</label>
                            <input type="file" name="duitnow_qr" accept="image/*"
                                class="w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-[10px] file:font-bold file:bg-purple-100 file:text-[#3b0764] hover:file:bg-purple-200">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="open = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl transition cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 bg-[#3b0764] hover:bg-[#2e0550] text-white font-bold rounded-xl shadow transition cursor-pointer">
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
                paidAt = $event.detail.paid_at;
            "
            @keydown.escape.window="if (!submitting) { if (showConfirmModal) showConfirmModal = false; else if (showRejectModal) showRejectModal = false; else open = false; }"
            x-show="open" x-cloak style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 overflow-y-auto">
            <div @click.away="if (!submitting && !showConfirmModal && !showRejectModal) open = false" class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl space-y-4 my-8 relative">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                            Deposit Payment Verification
                        </span>
                        <h3 class="text-sm font-black text-slate-800 mt-1">
                            Verify Transfer Receipt & Hand Over Room
                        </h3>
                    </div>
                    <button type="button" @click="open = false" :disabled="submitting" class="text-slate-400 hover:text-slate-600 text-lg font-bold cursor-pointer">&times;</button>
                </div>

                <div class="space-y-4 text-xs">
                    <div class="p-3 bg-emerald-50/60 rounded-xl border border-emerald-200 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase block">Student</span>
                            <strong class="text-slate-900" x-text="studentName"></strong>
                            <p class="text-[11px] text-slate-500" x-text="'Paid on: ' + paidAt"></p>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] text-slate-400 font-bold uppercase block">Deposit Amount</span>
                            <strong class="text-base font-black text-emerald-700" x-text="'RM ' + depositAmount"></strong>
                        </div>
                    </div>

                    <!-- Receipt Preview / Attachment -->
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-500 block mb-1.5">Bank Transfer Receipt Slip</span>
                        <div class="border-2 border-dashed border-slate-200 rounded-xl p-3 bg-slate-50 text-center">
                            <template x-if="receiptUrl && (receiptUrl.endsWith('.jpg') || receiptUrl.endsWith('.jpeg') || receiptUrl.endsWith('.png'))">
                                <a :href="receiptUrl" target="_blank" class="block group">
                                    <img :src="receiptUrl" alt="Deposit Receipt" class="max-h-60 mx-auto rounded-lg shadow-sm object-contain group-hover:opacity-90 transition">
                                    <span class="text-[10px] text-purple-600 font-bold mt-2 block hover:underline">Click to view full image in new tab &nearr;</span>
                                </a>
                            </template>
                            <template x-if="receiptUrl && !receiptUrl.endsWith('.jpg') && !receiptUrl.endsWith('.jpeg') && !receiptUrl.endsWith('.png')">
                                <div class="py-6 space-y-2">
                                    <svg class="w-10 h-10 mx-auto text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    <p class="font-bold text-slate-700">Official PDF Payment Document</p>
                                    <a :href="receiptUrl" target="_blank" class="inline-block px-3 py-1.5 bg-[#3b0764] text-white rounded-lg font-bold text-xs shadow-xs hover:bg-[#2e0550] transition">
                                        Open PDF Receipt Slip &nearr;
                                    </a>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <!-- Reject Receipt Trigger Button -->
                        <button type="button" @click="showRejectModal = true"
                            class="w-full sm:w-auto px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold rounded-xl border border-rose-200 transition cursor-pointer text-xs">
                            Reject Slip
                        </button>

                        <!-- Confirm & Assign Trigger Button -->
                        <button type="button" @click="showConfirmModal = true"
                            class="w-full sm:w-auto px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md transition flex items-center justify-center gap-1.5 cursor-pointer text-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Confirm Deposit & Assign Room</span>
                        </button>
                    </div>
                </div>

                <!-- Custom Confirmation Modal (Replaces browser confirm) -->
                <div x-show="showConfirmModal" x-cloak style="display: none;"
                    class="fixed inset-0 z-60 flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-sm"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0">
                    
                    <div @click.away="if (!submitting) showConfirmModal = false"
                        class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-slate-100 space-y-5"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95">
                        
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-base font-black text-slate-900 tracking-tight">
                                    Confirm Deposit & Hand Over Room
                                </h3>
                                <p class="text-xs text-slate-500 leading-relaxed">
                                    Are you sure you have received the funds in your account? This will officially activate the tenancy and assign the room.
                                </p>
                            </div>
                        </div>

                        <!-- Summary Details Box -->
                        <div class="p-4 bg-emerald-50/60 rounded-2xl border border-emerald-200/80 space-y-2 text-xs">
                            <div class="flex items-center justify-between border-b border-emerald-200/50 pb-2">
                                <span class="text-slate-500 font-medium">Student Tenant</span>
                                <strong class="text-slate-900" x-text="studentName"></strong>
                            </div>
                            <div class="flex items-center justify-between border-b border-emerald-200/50 pb-2">
                                <span class="text-slate-500 font-medium">Allocated Room</span>
                                <strong class="text-[#3b0764]" x-text="roomName"></strong>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500 font-medium">Verified Deposit Amount</span>
                                <strong class="text-emerald-700 font-black text-sm" x-text="'RM ' + depositAmount"></strong>
                            </div>
                        </div>

                        <form x-ref="confirmForm" :action="actionUrl" method="POST" class="space-y-4">
                            @csrf
                            <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
                                <button type="button" @click="showConfirmModal = false" :disabled="submitting"
                                    class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm rounded-xl transition cursor-pointer">
                                    Cancel
                                </button>
                                <button type="button" @click="submitting = true; $refs.confirmForm.submit()" :disabled="submitting"
                                    :class="{'opacity-75 cursor-wait': submitting, 'hover:bg-emerald-700 cursor-pointer shadow-md': !submitting}"
                                    class="px-6 py-2.5 bg-emerald-600 text-white font-bold text-xs sm:text-sm rounded-xl transition flex items-center gap-2">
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

                <!-- Custom Rejection Modal (Replaces browser confirm) -->
                <div x-show="showRejectModal" x-cloak style="display: none;"
                    class="fixed inset-0 z-60 flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-sm"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0">
                    
                    <div @click.away="if (!submitting) showRejectModal = false"
                        class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-slate-100 space-y-4"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95">
                        
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-base font-black text-slate-900 tracking-tight">
                                    Reject Payment Receipt
                                </h3>
                                <p class="text-xs text-slate-500 leading-relaxed">
                                    The student will be notified of this rejection and requested to re-upload a valid transfer slip.
                                </p>
                            </div>
                        </div>

                        <form x-ref="rejectForm" :action="rejectUrl" method="POST" class="space-y-4 text-xs">
                            @csrf
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase mb-1">
                                    Reason for Rejection <span class="text-rose-500">*</span>
                                </label>
                                <textarea name="notes" x-model="rejectNotes" rows="3" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-rose-500 focus:ring-rose-500 p-3 leading-relaxed"
                                    placeholder="e.g. Transaction slip is blurry / Amount does not match / Bank reference unverified..."></textarea>
                            </div>

                            <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
                                <button type="button" @click="showRejectModal = false" :disabled="submitting"
                                    class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm rounded-xl transition cursor-pointer">
                                    Cancel
                                </button>
                                <button type="button" @click="submitting = true; $refs.rejectForm.submit()" :disabled="submitting || !rejectNotes"
                                    :class="{'opacity-75 cursor-wait': submitting, 'hover:bg-rose-700 cursor-pointer shadow-md': !submitting}"
                                    class="px-6 py-2.5 bg-rose-600 text-white font-bold text-xs sm:text-sm rounded-xl transition flex items-center gap-2">
                                    <template x-if="submitting">
                                        <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </template>
                                    <span x-text="submitting ? 'Rejecting...' : 'Reject & Request Re-upload'"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
