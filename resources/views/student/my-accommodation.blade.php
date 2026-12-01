<x-app-layout>
    <div x-data class="py-7 sm:py-8 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Teal Ocean Hero Banner -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 sm:p-7 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="space-y-2 min-w-0">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-[var(--to-aqua)]/25 text-xs font-semibold text-[var(--to-ice)]">
                        <svg class="w-3.5 h-3.5 text-[var(--to-bright)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <span>Student Tenancy Portal</span>
                        <span class="text-[var(--to-aqua)]/80">Session 2026/2027</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white [overflow-wrap:break-word]">
                        My Accommodation Dashboard
                    </h1>
                    <p class="text-xs sm:text-sm text-[var(--to-ice)]/85 max-w-2xl leading-relaxed">
                        Track your tenancy application progress, manage deposit verification, and review your assigned room and rent ledger.
                    </p>
                </div>

                @if ($property)
                    <div class="inline-flex items-center gap-2 bg-[var(--to-bright)]/15 border border-[var(--to-bright)]/40 px-4 py-2 rounded-2xl text-xs font-bold text-[var(--to-ice)] self-start md:self-center shrink-0">
                        <span class="w-2.5 h-2.5 rounded-full bg-[var(--to-bright)]"></span>
                        <span>Active Resident</span>
                    </div>
                @endif
            </section>

            <!-- Applications & Contracts Section -->
            @if ($myApplications && $myApplications->isNotEmpty())
                <section class="space-y-4">
                    <div class="flex items-center justify-between gap-3 flex-wrap">
                        <div class="flex items-center gap-2.5">
                            <h2 class="text-base font-extrabold text-[var(--to-ink)]">
                                My Tenancy Applications &amp; Contracts
                            </h2>
                            <span class="bg-[var(--to-ice)] text-[var(--to-deepest)] text-xs font-bold px-2.5 py-0.5 rounded-full border border-[var(--to-border-strong)] tabular-nums">
                                {{ $myApplications->count() }} Application{{ $myApplications->count() > 1 ? 's' : '' }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-5">
                        @foreach ($myApplications as $app)
                            @php
                                $prop = $app->room?->property;
                                $thumb = $prop?->property_image ? asset('storage/' . $prop->property_image) : null;
                                $stepIndex = match ($app->status) {
                                    'pending' => 1,
                                    'contract_offered' => 2,
                                    'awaiting_deposit', 'payment_submitted' => 3,
                                    'approved' => 4,
                                    default => 0,
                                };
                                $progressRatio = match ($stepIndex) {
                                    1 => 0.16,
                                    2 => 0.50,
                                    3 => 0.82,
                                    4 => 1.0,
                                    default => 0.0,
                                };
                                $steps = [
                                    1 => ['label' => 'Applied', 'sub' => 'Submitted'],
                                    2 => ['label' => 'Contract', 'sub' => $stepIndex > 2 ? 'Signed' : ($stepIndex === 2 ? 'Ready to sign' : 'Pending')],
                                    3 => ['label' => 'Deposit', 'sub' => $app->status === 'payment_submitted' ? 'Verifying slip' : ($stepIndex > 3 ? 'Verified' : ($stepIndex === 3 ? 'Transfer due' : 'Pending'))],
                                    4 => ['label' => 'Handover', 'sub' => $stepIndex === 4 ? 'Active' : 'Final step'],
                                ];
                            @endphp

                            <article class="animate-enter animate-enter-delay-1 card-clay overflow-hidden">
                                <!-- 1. Property Visual Header -->
                                <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[var(--to-border)]/80 bg-[var(--to-surface-tint)]/60">
                                    <div class="flex items-center gap-4 min-w-0">
                                        @if ($thumb)
                                            <img src="{{ $thumb }}" alt="{{ $prop?->title }}" class="h-14 w-14 sm:h-16 sm:w-16 rounded-2xl object-cover border border-[var(--to-border)] shadow-xs shrink-0">
                                        @else
                                            <div class="h-14 w-14 sm:h-16 sm:w-16 rounded-2xl bg-[var(--to-ice)] border border-[var(--to-border-strong)] flex items-center justify-center text-[var(--to-deep)] shrink-0">
                                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="text-[11px] font-bold text-[var(--to-deepest)] bg-[var(--to-ice)] px-2.5 py-0.5 rounded-full border border-[var(--to-border-strong)]">
                                                    {{ $app->room?->room_name }} ({{ $app->is_private ? 'Private' : 'Shared' }})
                                                </span>
                                                <span class="text-xs font-medium text-[var(--to-ink-muted)] tabular-nums">Ref #APP-{{ str_pad($app->id, 4, '0', STR_PAD_LEFT) }}</span>
                                            </div>
                                            <h3 class="text-base sm:text-lg font-extrabold text-[var(--to-ink)] truncate mt-1">{{ $prop?->title }}</h3>
                                            <p class="text-xs text-[var(--to-ink-muted)] truncate">{{ $prop?->address }}</p>
                                        </div>
                                    </div>

                                    <div class="shrink-0">
                                        @if ($app->status === 'pending')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-900 border border-amber-200 text-xs font-bold rounded-full">
                                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                                Under Review
                                            </span>
                                        @elseif ($app->status === 'contract_offered')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-primary)] text-xs font-bold rounded-full">
                                                <span class="w-2 h-2 rounded-full bg-[var(--to-primary)]"></span>
                                                Sign Contract
                                            </span>
                                        @elseif ($app->status === 'awaiting_deposit')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-900 border border-amber-300 text-xs font-bold rounded-full">
                                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                                Action Required: Pay Deposit
                                            </span>
                                        @elseif ($app->status === 'payment_submitted')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-[var(--to-ice)] text-[var(--to-deep)] border border-[var(--to-border-strong)] text-xs font-bold rounded-full">
                                                <span class="w-2 h-2 rounded-full bg-[var(--to-bright)]"></span>
                                                Verifying Receipt
                                            </span>
                                        @elseif ($app->status === 'approved')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-900 border border-emerald-200 text-xs font-bold rounded-full">
                                                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                                Tenancy Active
                                            </span>
                                        @elseif ($app->status === 'rejected')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-50 text-rose-800 border border-rose-200 text-xs font-bold rounded-full">
                                                Declined
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="p-5 sm:p-6 space-y-5">
                                    <!-- 2. Skeuomorphic Recessed Track & Connected Node Stepper -->
                                    @if ($app->status !== 'rejected')
                                        <div class="space-y-3">
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="font-semibold text-[var(--to-ink-secondary)]">Tenancy Onboarding Progress</span>
                                                <span class="font-bold text-[var(--to-deep)] tabular-nums">Step {{ $stepIndex }} of 4</span>
                                            </div>

                                            <!-- Recessed Skeuo Progress Track -->
                                            <div class="skeuo-track h-2.5 rounded-full w-full relative">
                                                <div class="skeuo-fill h-full w-full rounded-full origin-left"
                                                    style="transform: scaleX({{ $progressRatio }});"></div>
                                            </div>

                                            <!-- 4 Step Nodes -->
                                            <div class="grid grid-cols-4 gap-2 pt-1">
                                                @foreach ($steps as $num => $stepInfo)
                                                    @php
                                                        $isDone = $stepIndex > $num || ($stepIndex === 4 && $num === 4);
                                                        $isActive = $stepIndex === $num && !$isDone;
                                                    @endphp
                                                    <div class="flex flex-col items-center text-center">
                                                        @if ($isDone)
                                                            <div class="skeuo-node-done w-8 h-8 rounded-full flex items-center justify-center">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                                </svg>
                                                            </div>
                                                        @elseif ($isActive)
                                                            <div class="skeuo-node-active w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold tabular-nums">
                                                                {{ $num }}
                                                            </div>
                                                        @else
                                                            <div class="skeuo-node-idle w-8 h-8 rounded-full text-[var(--to-ink-muted)] flex items-center justify-center text-xs font-bold tabular-nums">
                                                                {{ $num }}
                                                            </div>
                                                        @endif
                                                        <span class="mt-2 text-xs font-bold {{ $isActive ? 'text-[var(--to-deepest)]' : ($isDone ? 'text-[var(--to-deep)]' : 'text-[var(--to-ink-muted)]') }}">
                                                            {{ $stepInfo['label'] }}
                                                        </span>
                                                        <span class="text-[11px] {{ $isActive ? 'text-[var(--to-primary)] font-semibold' : 'text-[var(--to-ink-muted)]' }} hidden sm:block">
                                                            {{ $stepInfo['sub'] }}
                                                        </span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    <!-- 3. Recessed Skeuomorphic Spec Strip -->
                                    <div class="skeuo-well grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-[var(--to-border)] rounded-2xl text-xs">
                                        <div class="p-3.5 sm:px-4">
                                            <span class="text-[11px] text-[var(--to-ink-muted)] font-semibold block">Tenancy Period</span>
                                            <strong class="text-[var(--to-ink)] font-bold tabular-nums mt-0.5 block">{{ $app->check_in_date?->format('d M Y') }} to {{ $app->check_out_date?->format('d M Y') }}</strong>
                                        </div>
                                        <div class="p-3.5 sm:px-4">
                                            <span class="text-[11px] text-[var(--to-ink-muted)] font-semibold block">Security Deposit</span>
                                            <strong class="text-[var(--to-deepest)] font-extrabold tabular-nums mt-0.5 inline-block">RM {{ number_format($app->deposit_amount, 2) }}</strong>
                                            <span class="text-[11px] text-[var(--to-ink-muted)] font-medium">({{ ucfirst($app->deposit_status) }})</span>
                                        </div>
                                        <div class="p-3.5 sm:px-4">
                                            <span class="text-[11px] text-[var(--to-ink-muted)] font-semibold block">Landlord Contact</span>
                                            <strong class="text-[var(--to-ink)] mt-0.5 block">{{ $prop?->landlord?->name }}</strong>
                                            <span class="text-[11px] text-[var(--to-ink-muted)] tabular-nums">{{ $prop?->landlord?->phone_number ?? '-' }}</span>
                                        </div>
                                    </div>

                                    <!-- 4. Contextual Action Required Callout -->
                                    @if ($app->status === 'contract_offered')
                                        <div class="p-4 bg-[var(--to-ice)]/70 border border-[var(--to-border-strong)] border-l-4 border-l-[var(--to-primary)] rounded-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                            <div class="space-y-0.5">
                                                <h4 class="text-xs font-extrabold text-[var(--to-deepest)]">Digital Tenancy Contract Ready to Sign</h4>
                                                <p class="text-xs text-[var(--to-ink-secondary)]">Review your customized agreement and house rules, then electronically sign to proceed.</p>
                                            </div>
                                            <a href="{{ route('rental.applications.contract', $app->id) }}"
                                                class="btn-clay-primary px-5 py-2.5 text-xs font-bold rounded-xl flex items-center justify-center gap-1.5 cursor-pointer whitespace-nowrap">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                </svg>
                                                <span>Review &amp; Sign Agreement</span>
                                            </a>
                                        </div>
                                    @elseif ($app->status === 'awaiting_deposit')
                                        <div class="p-4 bg-amber-50/90 border border-amber-200 border-l-4 border-l-amber-500 rounded-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                            <div class="space-y-0.5">
                                                <h4 class="text-xs font-extrabold text-amber-950">Agreement Signed &mdash; Next: Transfer Security Deposit</h4>
                                                <p class="text-xs text-amber-900/90">Transfer <strong class="tabular-nums">RM {{ number_format($app->deposit_amount, 2) }}</strong> to the landlord&apos;s account and upload your receipt slip.</p>
                                            </div>
                                            <button type="button"
                                                onclick="triggerDepositModal('{{ route('rental.applications.submit_deposit', $app->id) }}', '{{ number_format($app->deposit_amount, 2) }}', {{ json_encode($prop?->bank_name ?? 'Contact Landlord') }}, {{ json_encode($prop?->bank_account_number ?? '-') }}, {{ json_encode($prop?->bank_account_holder ?? ($prop?->landlord?->name ?? '-')) }}, {{ json_encode($prop?->duitnow_qr ? asset('storage/' . $prop->duitnow_qr) : '') }})"
                                                class="btn-clay-primary px-5 py-2.5 text-xs font-bold rounded-xl flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                                </svg>
                                                <span>Upload Deposit Receipt</span>
                                            </button>
                                        </div>
                                    @elseif ($app->status === 'payment_submitted')
                                        <div class="p-4 bg-emerald-50/80 border border-emerald-200 rounded-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs">
                                            <div class="flex items-center gap-2.5">
                                                <svg class="w-5 h-5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <div>
                                                    <strong class="text-emerald-950 block">Deposit Receipt Uploaded</strong>
                                                    <span class="text-[11px] text-emerald-900/80">The landlord has been notified to verify your payment slip and officially hand over the room.</span>
                                                </div>
                                            </div>
                                            @if ($app->deposit_receipt)
                                                <a href="{{ asset('storage/' . $app->deposit_receipt) }}" target="_blank"
                                                    class="btn-clay-soft px-3.5 py-2 text-emerald-900 rounded-xl font-bold text-xs whitespace-nowrap self-start sm:self-center">
                                                    View Receipt Slip
                                                </a>
                                            @endif
                                        </div>
                                    @elseif ($app->status === 'rejected')
                                        <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-900 space-y-1">
                                            <strong>Application Declined by Landlord</strong>
                                            <p class="text-[11px] text-rose-800">Reason: {{ $app->landlord_notes ?? 'Room slot is no longer available.' }}</p>
                                        </div>
                                    @endif

                                    <!-- Footer Links -->
                                    <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-[var(--to-border)]/70 text-xs">
                                        <div class="flex items-center gap-4">
                                            <a href="{{ route('chat.start', ['receiverId' => $app->room?->property?->user_id, 'type' => 'property', 'ref_id' => $app->room?->property_id]) }}"
                                                class="text-[var(--to-deep)] hover:text-[var(--to-deepest)] font-bold hover:underline inline-flex items-center gap-1.5 cursor-pointer">
                                                <svg class="w-4 h-4 text-[var(--to-primary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                                </svg>
                                                <span>Chat with Landlord</span>
                                            </a>
                                            @if ($app->room?->property?->user_id)
                                                <a href="{{ route('landlord-reports.create', ['landlord_id' => $app->room->property->user_id, 'property_id' => $app->room->property_id]) }}"
                                                    class="text-rose-700 hover:text-rose-800 font-bold hover:underline inline-flex items-center gap-1 cursor-pointer">
                                                    <span>Report Landlord</span>
                                                </a>
                                            @endif
                                        </div>

                                        @if (!in_array($app->status, ['pending', 'contract_offered']))
                                            <a href="{{ route('rental.applications.contract', $app->id) }}" target="_blank"
                                                class="text-[var(--to-ink-secondary)] hover:text-[var(--to-deep)] font-bold inline-flex items-center gap-1.5 cursor-pointer">
                                                <svg class="w-4 h-4 text-[var(--to-primary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                <span>View Tenancy Agreement</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($property)
                <!-- Active Tenancy Layout (Grid: Property & Room Details / Housemates) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                    <!-- Left Column (8 Cols): Accommodation Details, Financial Breakdown & Room -->
                    <div class="lg:col-span-8 space-y-6 min-w-0">

                        <!-- Main Accommodation Overview Card -->
                        <section class="card-clay animate-enter animate-enter-delay-1 p-6 space-y-6">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-[var(--to-border)] pb-4">
                                <div class="min-w-0">
                                    <span class="inline-block text-[11px] font-bold text-[var(--to-deepest)] bg-[var(--to-ice)] px-2.5 py-0.5 rounded-lg border border-[var(--to-border-strong)]">
                                        Assigned Property
                                    </span>
                                    <h2 class="text-lg sm:text-xl font-extrabold text-[var(--to-ink)] mt-1.5 truncate">{{ $property->title }}</h2>
                                    <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">{{ $property->address }}</p>
                                </div>
                                <div class="text-left sm:text-right shrink-0">
                                    <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Distance to Campus</span>
                                    <span class="text-sm font-extrabold text-[var(--to-deep)] tabular-nums">{{ $property->distance_km }} KM to UiTM Jasin</span>
                                </div>
                            </div>

                            <!-- Financial Breakdown Ledger (Recessed Skeuo Well) -->
                            <div class="space-y-3">
                                <h3 class="text-xs font-extrabold text-[var(--to-ink-secondary)]">Monthly Rent Split Ledger</h3>
                                <div class="skeuo-well grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 rounded-2xl text-xs">
                                    <div>
                                        <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Total House Rent</span>
                                        <p class="text-base font-extrabold text-[var(--to-deepest)] mt-0.5 tabular-nums">
                                            RM {{ number_format($financials['total_house_rent'], 0) }}
                                        </p>
                                    </div>
                                    <div>
                                        <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Total Shares Pool</span>
                                        <p class="text-base font-extrabold text-[var(--to-ink)] mt-0.5 tabular-nums">
                                            {{ $financials['total_shares'] }} Shares
                                        </p>
                                    </div>
                                    <div>
                                        <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Rate Per Share</span>
                                        <p class="text-base font-bold text-[var(--to-ink)] mt-0.5 tabular-nums">
                                            ~RM {{ number_format($financials['rent_per_share'], 0) }}
                                        </p>
                                    </div>
                                    <div>
                                        <span class="text-[11px] font-bold text-[var(--to-deep)] block">My Monthly Rent</span>
                                        <p class="text-base font-extrabold text-[var(--to-deep)] mt-0.5 tabular-nums">
                                            RM {{ number_format($financials['my_monthly_rent'], 0) }}
                                            <span class="text-[11px] font-medium text-[var(--to-ink-muted)]">({{ $financials['my_shares'] }} {{ Str::plural('Share', $financials['my_shares']) }})</span>
                                        </p>
                                    </div>
                                </div>

                                <!-- Read-Only Rent Status for Current Month -->
                                <div class="pt-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="text-[var(--to-ink-muted)] font-semibold">{{ now()->format('F Y') }} Rent:</span>
                                        @if ($currentRentRecord && $currentRentRecord->isPaid())
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-900 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                                Paid (Confirmed by Landlord)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[var(--to-well)] text-[var(--to-ink-secondary)] border border-[var(--to-border)]">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[var(--to-ink-muted)]"></span>
                                                Unpaid (Pay landlord directly)
                                            </span>
                                        @endif
                                    </div>

                                    @if ($property->bank_account_number)
                                        <div class="text-xs text-[var(--to-ink-muted)] flex items-center gap-1.5">
                                            <span>Landlord Account:</span>
                                            <strong class="font-mono text-[var(--to-ink)] tabular-nums">{{ $property->bank_name ?? 'Bank' }} {{ $property->bank_account_number }}</strong>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Assigned Room Specifics -->
                            <div class="space-y-2.5">
                                <h3 class="text-xs font-extrabold text-[var(--to-ink-secondary)]">My Assigned Room</h3>
                                <div class="skeuo-well p-4 rounded-2xl flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3.5 min-w-0">
                                        <div class="w-11 h-11 rounded-xl bg-[var(--to-deepest)] text-[var(--to-aqua)] flex items-center justify-center font-extrabold text-sm shrink-0 shadow-sm">
                                            {{ substr($myRoom->room_name, 0, 1) }}
                                        </div>
                                        <div class="min-w-0">
                                            <h4 class="text-sm font-extrabold text-[var(--to-ink)] truncate">{{ $myRoom->room_name }}</h4>
                                            <p class="text-xs text-[var(--to-ink-muted)] mt-0.5">
                                                @if ($financials['is_private_room'])
                                                    <span class="text-amber-800 font-bold">Private Single Occupancy</span> (Double Share)
                                                @else
                                                    Shared Room (Capacity: {{ $myRoom->capacity }} Occupants)
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-bold px-3 py-1 rounded-full shrink-0 border {{ $financials['is_private_room'] ? 'bg-amber-50 text-amber-900 border-amber-200' : 'bg-[var(--to-ice)] text-[var(--to-deepest)] border-[var(--to-border-strong)]' }}">
                                        {{ $financials['is_private_room'] ? 'Private' : 'Shared' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Quick Action Buttons -->
                            <div class="pt-4 border-t border-[var(--to-border)] flex flex-wrap items-center gap-2.5">
                                <a href="{{ route('chat.start', ['receiverId' => $property->user_id, 'type' => 'property', 'ref_id' => $property->id]) }}"
                                    class="btn-clay-primary inline-flex items-center gap-1.5 px-4 py-2.5 text-xs font-bold rounded-xl">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    <span>Chat with Landlord</span>
                                </a>

                                @if ($property->verification_document)
                                    <a href="{{ asset('storage/' . $property->verification_document) }}"
                                        target="_blank"
                                        class="btn-clay-soft inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs font-bold rounded-xl">
                                        <svg class="w-4 h-4 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span>Proof of Tenancy Address</span>
                                    </a>
                                @endif

                                <a href="{{ route('landlord-reports.create', ['landlord_id' => $property->user_id, 'property_id' => $property->id]) }}"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold rounded-xl transition-colors">
                                    <span>Report Landlord</span>
                                </a>
                            </div>

                        </section>

                    </div>

                    <!-- Right Column (4 Cols): Landlord & Housemates Profile Cards -->
                    <div class="lg:col-span-4 space-y-6 min-w-0">

                        <!-- Landlord Info Card -->
                        <section class="card-clay animate-enter animate-enter-delay-2 p-5 space-y-4">
                            <h3 class="text-xs font-extrabold text-[var(--to-ink-secondary)]">Landlord Details</h3>
                            <div class="flex items-center gap-3.5">
                                <div class="w-12 h-12 rounded-2xl bg-[var(--to-ice)] border border-[var(--to-border-strong)] text-[var(--to-deepest)] font-extrabold text-sm flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($property->landlord->name ?? 'L', 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-sm font-bold text-[var(--to-ink)] truncate">
                                        {{ $property->landlord->name ?? 'Landlord' }}</h4>
                                    <p class="text-xs text-[var(--to-ink-muted)] truncate">
                                        {{ $property->landlord->email ?? '-' }}</p>
                                    <p class="text-xs text-[var(--to-deep)] font-bold mt-0.5 tabular-nums">
                                        {{ $property->landlord->phone_number ?? '-' }}</p>
                                </div>
                            </div>
                        </section>

                        <!-- Housemates List -->
                        <section class="card-clay animate-enter animate-enter-delay-3 p-5 space-y-4">
                            <div class="flex items-center justify-between">
                                <h3 class="text-xs font-extrabold text-[var(--to-ink-secondary)]">Housemates</h3>
                                <span class="text-[11px] font-bold text-[var(--to-deepest)] bg-[var(--to-ice)] border border-[var(--to-border)] px-2.5 py-0.5 rounded-full tabular-nums">
                                    {{ $housemates->count() }} Others
                                </span>
                            </div>

                            <div class="space-y-2.5">
                                @forelse($housemates as $tenant)
                                    <div class="p-3 bg-[var(--to-surface-tint)] border border-[var(--to-border)] rounded-xl flex items-center justify-between gap-2.5 text-xs">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <div class="w-8 h-8 rounded-full bg-[var(--to-deep)] text-white text-[11px] font-bold flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($tenant->student->name, 0, 2)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-bold text-[var(--to-ink)] truncate">
                                                    {{ $tenant->student->name }}</p>
                                                <p class="text-[11px] text-[var(--to-ink-muted)] truncate">
                                                    {{ $tenant->room->room_name }}</p>
                                            </div>
                                        </div>

                                        <a href="{{ route('chat.start', ['receiverId' => $tenant->student->id, 'type' => 'student', 'ref_id' => $property->id]) }}"
                                            class="btn-clay-soft px-3 py-1.5 text-[11px] font-bold rounded-lg whitespace-nowrap shrink-0">
                                            Chat
                                        </a>
                                    </div>
                                @empty
                                    <div class="p-4 bg-[var(--to-surface-tint)] border border-dashed border-[var(--to-border-strong)] rounded-xl text-center text-[var(--to-ink-muted)] text-xs">
                                        No other housemates assigned yet.
                                    </div>
                                @endforelse
                            </div>
                        </section>

                    </div>

                </div>
            @elseif ($myApplications->isEmpty())
                <!-- Empty State: Student Not Yet Assigned to Any House -->
                <section class="card-clay animate-enter p-10 sm:p-14 text-center space-y-4">
                    <div class="w-16 h-16 rounded-2xl bg-[var(--to-ice)] text-[var(--to-deep)] border border-[var(--to-border-strong)] flex items-center justify-center mx-auto">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="max-w-md mx-auto space-y-1.5">
                        <h2 class="text-base sm:text-lg font-extrabold text-[var(--to-ink)]">No Active Accommodation Record</h2>
                        <p class="text-xs sm:text-sm text-[var(--to-ink-muted)] leading-relaxed">
                            You are not currently assigned to any rental accommodation. Browse verified listings or contact your landlord to assign your room.
                        </p>
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('properties.directory') }}"
                            class="btn-clay-primary inline-flex items-center gap-2 px-6 py-2.5 text-xs font-bold rounded-xl">
                            <span>Explore Verified Directory</span>
                        </a>
                    </div>
                </section>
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
