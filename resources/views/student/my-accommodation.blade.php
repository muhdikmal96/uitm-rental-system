<x-app-layout>
    <div x-data class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-[1250px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Standardized Portal Header -->
            <div
                class="bg-gradient-to-r from-purple-950 via-purple-900 to-indigo-950 border border-white/10 rounded-2xl shadow-md p-6 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-purple-200 text-xs font-bold backdrop-blur-sm border border-white/10 mb-2">
                        <span>🔑</span>
                        <span class="tracking-wide uppercase">Student Tenancy Portal</span>
                        <span class="text-purple-300 font-normal">&bull; Session 2026/2027</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight">
                        My Accommodation Dashboard
                    </h1>
                </div>

                @if ($property)
                    <div
                        class="inline-flex items-center gap-2 bg-emerald-500/20 border border-emerald-400/30 px-3.5 py-2 rounded-xl text-xs font-bold text-emerald-300 self-start md:self-auto shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Active Resident</span>
                    </div>
                @endif
            </div>

            <!-- Applications & Contracts Section -->
            @if ($myApplications && $myApplications->isNotEmpty())
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <h2 class="text-sm font-black text-slate-800 uppercase tracking-wide">
                                My Tenancy Applications & Contracts
                            </h2>
                            <span class="bg-purple-100 text-[#3b0764] text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border border-purple-200">
                                {{ $myApplications->count() }} Application{{ $myApplications->count() > 1 ? 's' : '' }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @foreach ($myApplications as $app)
                            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-4 hover:border-purple-300 transition">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-3">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="text-[10px] font-bold uppercase text-purple-700 bg-purple-50 px-2 py-0.5 rounded border border-purple-200">
                                                {{ $app->room?->room_name }} ({{ $app->is_private ? 'Private Room' : 'Shared Slot' }})
                                            </span>
                                            <h3 class="text-sm font-black text-slate-800">{{ $app->room?->property?->title }}</h3>
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $app->room?->property?->address }}</p>
                                    </div>

                                    <div>
                                        @if ($app->status === 'pending')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold rounded-full">
                                                <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                                                Application Under Review
                                            </span>
                                        @elseif ($app->status === 'contract_offered')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-purple-100 text-[#3b0764] border border-purple-300 text-xs font-black rounded-full animate-pulse">
                                                Action Required: Sign Contract
                                            </span>
                                        @elseif ($app->status === 'awaiting_deposit')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-800 border border-blue-300 text-xs font-bold rounded-full">
                                                Action Required: Pay Deposit
                                            </span>
                                        @elseif ($app->status === 'payment_submitted')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-800 border border-emerald-300 text-xs font-bold rounded-full">
                                                Deposit Slip Uploaded • Verifying
                                            </span>
                                        @elseif ($app->status === 'approved')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-100 text-emerald-800 border border-emerald-300 text-xs font-black rounded-full">
                                                Tenancy Active
                                            </span>
                                        @elseif ($app->status === 'rejected')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-50 text-rose-800 border border-rose-200 text-xs font-bold rounded-full">
                                                Declined
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Progress Stepper -->
                                <div class="grid grid-cols-4 gap-2 text-center text-[10px] font-bold">
                                    <div class="p-2 rounded-xl {{ in_array($app->status, ['pending', 'contract_offered', 'awaiting_deposit', 'payment_submitted', 'approved']) ? 'bg-[#3b0764] text-white shadow-xs' : 'bg-slate-100 text-slate-400' }}">
                                        1. Applied
                                    </div>
                                    <div class="p-2 rounded-xl {{ in_array($app->status, ['contract_offered', 'awaiting_deposit', 'payment_submitted', 'approved']) ? 'bg-[#3b0764] text-white shadow-xs' : 'bg-slate-100 text-slate-400' }}">
                                        2. Contract Offer
                                    </div>
                                    <div class="p-2 rounded-xl {{ in_array($app->status, ['awaiting_deposit', 'payment_submitted', 'approved']) ? 'bg-[#3b0764] text-white shadow-xs' : 'bg-slate-100 text-slate-400' }}">
                                        3. Sign & Deposit
                                    </div>
                                    <div class="p-2 rounded-xl {{ $app->status === 'approved' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-400' }}">
                                        4. Handover Active
                                    </div>
                                </div>

                                <!-- Metadata Details -->
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-3.5 bg-slate-50 rounded-xl border border-slate-100 text-xs">
                                    <div>
                                        <span class="text-[10px] text-slate-400 font-bold uppercase block">Tenancy Dates</span>
                                        <strong class="text-slate-800 font-bold">{{ $app->check_in_date?->format('d M Y') }} &rarr; {{ $app->check_out_date?->format('d M Y') }}</strong>
                                    </div>
                                    <div>
                                        <span class="text-[10px] text-slate-400 font-bold uppercase block">Security Deposit</span>
                                        <strong class="text-[#3b0764] font-black">RM {{ number_format($app->deposit_amount, 2) }}</strong>
                                        <span class="text-[10px] text-slate-500 font-semibold">({{ ucfirst($app->deposit_status) }})</span>
                                    </div>
                                    <div>
                                        <span class="text-[10px] text-slate-400 font-bold uppercase block">Landlord Contact</span>
                                        <strong class="text-slate-800">{{ $app->room?->property?->landlord?->name }}</strong>
                                        <p class="text-[10px] text-slate-500">{{ $app->room?->property?->landlord?->phone_number ?? '-' }}</p>
                                    </div>
                                </div>

                                <!-- Context Callout for Action Required -->
                                @if ($app->status === 'contract_offered')
                                    <div class="p-4 bg-purple-50 border-2 border-purple-200 rounded-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                        <div class="space-y-0.5">
                                            <h4 class="text-xs font-black text-[#3b0764]">Digital Tenancy Contract Ready to Sign</h4>
                                            <p class="text-[11px] text-slate-600">The landlord has issued your customized agreement and house rules. Review and electronically sign to secure your room allocation.</p>
                                        </div>
                                        <a href="{{ route('rental.applications.contract', $app->id) }}"
                                            class="px-5 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow transition flex items-center justify-center gap-1.5 cursor-pointer whitespace-nowrap">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                            <span>Review & Sign Agreement</span>
                                        </a>
                                    </div>
                                @elseif ($app->status === 'awaiting_deposit')
                                    <div class="p-4 bg-blue-50 border-2 border-blue-200 rounded-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                        <div class="space-y-0.5">
                                            <h4 class="text-xs font-black text-blue-900">Agreement Signed! Transfer Security Deposit</h4>
                                            <p class="text-[11px] text-slate-600">Please transfer RM {{ number_format($app->deposit_amount, 2) }} to the landlord's account and upload your payment receipt slip.</p>
                                        </div>
                                        <button type="button"
                                            onclick="triggerDepositModal('{{ route('rental.applications.submit_deposit', $app->id) }}', '{{ number_format($app->deposit_amount, 2) }}', {{ json_encode($app->room?->property?->bank_name ?? 'Contact Landlord') }}, {{ json_encode($app->room?->property?->bank_account_number ?? '-') }}, {{ json_encode($app->room?->property?->bank_account_holder ?? ($app->room?->property?->landlord?->name ?? '-')) }}, {{ json_encode($app->room?->property?->duitnow_qr ? asset('storage/' . $app->room->property->duitnow_qr) : '') }})"
                                            class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow transition flex items-center justify-center gap-1.5 cursor-pointer whitespace-nowrap">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                            </svg>
                                            <span>Upload Deposit Receipt</span>
                                        </button>
                                    </div>
                                @elseif ($app->status === 'payment_submitted')
                                    <div class="p-3.5 bg-emerald-50/70 border border-emerald-200 rounded-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <div>
                                                <strong class="text-emerald-900 block">Deposit Receipt Uploaded</strong>
                                                <span class="text-[11px] text-slate-600">The landlord has been notified to verify your payment slip and officially hand over the room.</span>
                                            </div>
                                        </div>
                                        @if ($app->deposit_receipt)
                                            <a href="{{ asset('storage/' . $app->deposit_receipt) }}" target="_blank"
                                                class="px-3 py-1.5 bg-white border border-emerald-300 text-emerald-800 rounded-lg font-bold text-xs hover:bg-emerald-50 transition whitespace-nowrap self-start sm:self-center">
                                                View Receipt Slip &nearr;
                                            </a>
                                        @endif
                                    </div>
                                @elseif ($app->status === 'rejected')
                                    <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800 space-y-1">
                                        <strong>Application Declined by Landlord</strong>
                                        <p class="text-[11px] text-rose-700">Reason: {{ $app->landlord_notes ?? 'Room slot is no longer available.' }}</p>
                                    </div>
                                @endif

                                <!-- Footer Links -->
                                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('chat.start', ['receiverId' => $app->room?->property?->user_id, 'type' => 'property', 'ref_id' => $app->room?->property_id]) }}"
                                            class="text-[#3b0764] font-bold hover:underline inline-flex items-center gap-1 cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                            </svg>
                                            <span>Chat with Landlord</span>
                                        </a>
                                        @if ($app->room?->property?->user_id)
                                            <a href="{{ route('landlord-reports.create', ['landlord_id' => $app->room->property->user_id, 'property_id' => $app->room->property_id]) }}"
                                                class="text-rose-600 font-bold hover:underline inline-flex items-center gap-1 cursor-pointer">
                                                <span>Report Landlord</span>
                                            </a>
                                        @endif
                                    </div>

                                    @if (!in_array($app->status, ['pending', 'contract_offered']))
                                        <a href="{{ route('rental.applications.contract', $app->id) }}" target="_blank"
                                            class="text-slate-600 hover:text-[#3b0764] font-bold inline-flex items-center gap-1 cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            <span>View Tenancy Agreement &nearr;</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($property)
                <!-- Active Tenancy Layout (Grid: Property & Room Details / Housemates) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                    <!-- Left Column (8 Cols): Accommodation Details, Financial Breakdown & Photos -->
                    <div class="lg:col-span-8 space-y-6">

                        <!-- Main Accommodation Overview Card -->
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
                            <div
                                class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-4">
                                <div>
                                    <span
                                        class="text-[10px] font-bold uppercase tracking-wider text-purple-700 bg-purple-50 px-2 py-0.5 rounded border border-purple-200">
                                        Assigned Property
                                    </span>
                                    <h2 class="text-lg font-black text-slate-800 mt-1">{{ $property->title }}</h2>
                                    <p class="text-xs text-slate-500">{{ $property->address }}</p>
                                </div>
                                <div class="text-left sm:text-right">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase block">Distance to
                                        Campus</span>
                                    <span class="text-xs font-bold text-slate-700">{{ $property->distance_km }} KM to
                                        UiTM Jasin</span>
                                </div>
                            </div>

                            <!-- Financial Breakdown Ledger -->
                            <div class="space-y-2">
                                <h4 class="text-xs font-black uppercase tracking-wider text-slate-400">Monthly Rent
                                    Split Ledger</h4>
                                <div
                                    class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-4 bg-purple-50/40 border border-purple-100 rounded-xl text-xs">
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Total House
                                            Rent</span>
                                        <p class="text-sm font-black text-[#3b0764] mt-0.5">RM
                                            {{ number_format($financials['total_house_rent'], 0) }}</p>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Total Shares
                                            Pool</span>
                                        <p class="text-sm font-black text-slate-800 mt-0.5">
                                            {{ $financials['total_shares'] }} Shares</p>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Rate Per
                                            Share</span>
                                        <p class="text-sm font-bold text-slate-800 mt-0.5">~RM
                                            {{ number_format($financials['rent_per_share'], 0) }}</p>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-emerald-800 uppercase block">My Monthly
                                            Rent</span>
                                        <p class="text-base font-black text-emerald-700 mt-0.5">
                                            RM {{ number_format($financials['my_monthly_rent'], 0) }}
                                            <span
                                                class="text-[10px] font-normal text-slate-500">({{ $financials['my_shares'] }}
                                                {{ Str::plural('Share', $financials['my_shares']) }})</span>
                                        </p>
                                    </div>
                                </div>

                                <!-- Read-Only Rent Status for Current Month -->
                                <div class="mt-3 pt-3 border-t border-purple-100/70 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="text-slate-500 font-medium">{{ now()->format('F Y') }} Rent:</span>
                                        @if ($currentRentRecord && $currentRentRecord->isPaid())
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-black bg-emerald-100 text-emerald-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Paid &bull; Confirmed by Landlord
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                                Unpaid &bull; Pay landlord directly
                                            </span>
                                        @endif
                                    </div>

                                    @if ($property->bank_account_number)
                                        <div class="text-[11px] text-slate-500 flex items-center gap-1">
                                            <span>Landlord Account:</span>
                                            <strong class="font-mono text-slate-700">{{ $property->bank_name ?? 'Bank' }} {{ $property->bank_account_number }}</strong>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Assigned Room Specifics -->
                            <div class="space-y-2">
                                <h4 class="text-xs font-black uppercase tracking-wider text-slate-400">My Assigned Room
                                </h4>
                                <div
                                    class="p-4 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-xl bg-[#3b0764] text-white flex items-center justify-center font-bold text-sm">
                                            {{ substr($myRoom->room_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <h5 class="text-xs font-black text-slate-800">{{ $myRoom->room_name }}</h5>
                                            <p class="text-[11px] text-slate-500 mt-0.5">
                                                @if ($financials['is_private_room'])
                                                    <span class="text-amber-700 font-bold">Private Single
                                                        Occupancy</span> (Double Share)
                                                @else
                                                    Shared Room &bull; Capacity: {{ $myRoom->capacity }} Occupants
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <span
                                        class="text-xs font-bold px-3 py-1 rounded-full {{ $financials['is_private_room'] ? 'bg-amber-100 text-amber-800' : 'bg-purple-100 text-[#3b0764]' }}">
                                        {{ $financials['is_private_room'] ? 'Private' : 'Shared' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Quick Action Buttons: Official Verification Letter / Proof Document -->
                            <div class="pt-2 border-t border-slate-100 flex flex-wrap items-center gap-2">
                                @if ($property->verification_document)
                                    <a href="{{ asset('storage/' . $property->verification_document) }}"
                                        target="_blank"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        View Proof of Tenancy Address (Utility Bill)
                                    </a>
                                @endif

                                <div class="flex items-center gap-2">
                                    <a href="{{ route('chat.start', ['receiverId' => $property->user_id, 'type' => 'property', 'ref_id' => $property->id]) }}"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                        </svg>
                                        Chat with Landlord
                                    </a>
                                    <a href="{{ route('landlord-reports.create', ['landlord_id' => $property->user_id, 'property_id' => $property->id]) }}"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold rounded-xl transition">
                                        Report Landlord
                                    </a>
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- Right Column (4 Cols): Housemates & Landlord Profile Card -->
                    <div class="lg:col-span-4 space-y-6">

                        <!-- Landlord Info Card -->
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-4">
                            <h3 class="text-xs font-black uppercase tracking-wider text-slate-400">Landlord Details</h3>
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-11 h-11 rounded-full bg-slate-100 border border-slate-200 text-[#3b0764] font-black text-sm flex items-center justify-center">
                                    {{ strtoupper(substr($property->landlord->name ?? 'L', 0, 2)) }}
                                </div>
                                <div class="overflow-hidden">
                                    <h4 class="text-xs font-bold text-slate-800 truncate">
                                        {{ $property->landlord->name ?? 'Landlord' }}</h4>
                                    <p class="text-[11px] text-slate-400 truncate">
                                        {{ $property->landlord->email ?? '-' }}</p>
                                    <p class="text-[11px] text-purple-700 font-semibold mt-0.5">
                                        {{ $property->landlord->phone_number ?? '-' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Housemates List -->
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-4">
                            <div class="flex items-center justify-between">
                                <h3 class="text-xs font-black uppercase tracking-wider text-slate-400">Housemates</h3>
                                <span
                                    class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">
                                    {{ $housemates->count() }} Others
                                </span>
                            </div>

                            <div class="space-y-3">
                                @forelse($housemates as $tenant)
                                    <div
                                        class="p-3 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-between text-xs">
                                        <div class="flex items-center gap-2.5 overflow-hidden">
                                            <div
                                                class="w-8 h-8 rounded-full bg-[#3b0764] text-white text-[10px] font-bold flex items-center justify-center flex-shrink-0">
                                                {{ strtoupper(substr($tenant->student->name, 0, 2)) }}
                                            </div>
                                            <div class="overflow-hidden">
                                                <p class="font-bold text-slate-800 truncate">
                                                    {{ $tenant->student->name }}</p>
                                                <p class="text-[10px] text-slate-400 truncate">
                                                    {{ $tenant->room->room_name }}</p>
                                            </div>
                                        </div>

                                        <a href="{{ route('chat.start', ['receiverId' => $tenant->student->id, 'type' => 'student', 'ref_id' => $property->id]) }}"
                                            class="px-2.5 py-1 text-[10px] font-bold text-purple-700 bg-purple-50 hover:bg-purple-100 rounded-lg transition whitespace-nowrap">
                                            Chat
                                        </a>
                                    </div>
                                @empty
                                    <div
                                        class="p-4 bg-slate-50 border border-dashed border-slate-200 rounded-xl text-center text-slate-400 text-xs">
                                        No other housemates assigned yet.
                                    </div>
                                @endforelse
                            </div>
                        </div>

                    </div>

                </div>
            @elseif ($myApplications->isEmpty())
                <!-- Empty State: Student Not Yet Assigned to Any House -->
                <div class="bg-white rounded-2xl border border-slate-200 p-10 sm:p-14 text-center shadow-sm space-y-4">
                    <div
                        class="w-16 h-16 rounded-full bg-purple-50 text-[#3b0764] flex items-center justify-center mx-auto">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="max-w-md mx-auto space-y-1">
                        <h3 class="text-base font-black text-slate-800">No Active Accommodation Record</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            You are not currently assigned to any rental accommodation. Browse verified listings or
                            contact your landlord to assign your room.
                        </p>
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('properties.directory') }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow transition">
                            Explore Verified Directory
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
    @include('student.partials.contract-modals')

    <script>
        function triggerDepositModal(url, deposit, bankName, bankAccount, bankHolder, duitnowQr) {
            window.dispatchEvent(new CustomEvent('open-deposit-modal', {
                detail: {
                    url: url,
                    deposit: deposit,
                    bank_name: bankName,
                    bank_account: bankAccount,
                    bank_holder: bankHolder,
                    duitnow_qr: duitnowQr
                }
            }));
        }
    </script>
</x-app-layout>

