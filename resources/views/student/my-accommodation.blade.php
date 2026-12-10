<x-app-layout>
    <div x-data="{
            hasLiveUpdate: false,
            loadedAtTs: {{ time() }},
            init() {
                const checkUpdates = async () => {
                    if (document.visibilityState !== 'visible') return;
                    try {
                        const res = await fetch(`{{ route('rental.applications.liveCheck') }}?scope=student&since_ts=${this.loadedAtTs}`, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        if (typeof data.changed_count === 'number' && data.changed_count > 0) {
                            this.hasLiveUpdate = true;
                        }
                    } catch (_) {}
                };
                setInterval(checkUpdates, 15000);
                document.addEventListener('visibilitychange', checkUpdates);
            }
        }" class="py-7 sm:py-8 min-h-screen">

        <!-- Live Application Status Floating Pill -->
        <div x-show="hasLiveUpdate" x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="fixed top-20 left-1/2 -translate-x-1/2 z-40">
            <button type="button" @click="window.location.reload()"
                class="btn-clay-primary px-4 py-2 rounded-full text-xs font-bold shadow-xl flex items-center gap-2 cursor-pointer">
                <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                <span>Application status updated · Refresh</span>
            </button>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Teal Ocean Hero Banner -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 sm:p-7 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="space-y-1.5 min-w-0">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white [overflow-wrap:break-word]">
                        Accommodation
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
                                Tenancy Applications &amp; Contracts
                            </h2>
                            <span class="bg-[var(--to-ice)] text-[var(--to-deepest)] text-xs font-bold px-2.5 py-0.5 rounded-full border border-[var(--to-border-strong)] tabular-nums whitespace-nowrap shrink-0">
                                {{ $myApplications->count() }} Application{{ $myApplications->count() > 1 ? 's' : '' }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-5">
                        @foreach ($myApplications as $app)
                            @php
                                $prop = $app->room?->property;
                                $thumb = $prop?->property_image ? media_url($prop->property_image) : null;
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
                                        @elseif ($app->status === 'expired')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-slate-100 text-slate-700 border border-slate-300 text-xs font-bold rounded-full">
                                                Expired
                                            </span>
                                        @elseif ($app->status === 'withdrawn')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-slate-100 text-slate-600 border border-slate-200 text-xs font-bold rounded-full">
                                                Withdrawn
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="p-5 sm:p-6 space-y-5">
                                    <!-- 2. Skeuomorphic Recessed Track & Connected Node Stepper -->
                                    @if (!in_array($app->status, ['rejected', 'expired', 'withdrawn']))
                                        <div class="space-y-3">
                                            <div class="flex items-center justify-between gap-2.5 flex-wrap text-xs">
                                                <span class="font-semibold text-[var(--to-ink-secondary)]">Tenancy Onboarding Progress</span>
                                                <div class="flex items-center gap-2.5 flex-wrap">
                                                    @if ($app->expires_at && $app->isCancellableByStudent())
                                                        <div data-expiry-countdown="{{ $app->expires_at->toIso8601String() }}"
                                                            title="Auto-expires: {{ $app->expires_at->format('d M Y, h:i A') }}"
                                                            class="countdown-capsule {{ $app->is_expiring_soon ? 'is-warning' : '' }} inline-flex items-center gap-2 px-2.5 py-1 rounded-xl text-[11px] font-bold">
                                                            <svg class="w-3.5 h-3.5 text-[var(--to-primary)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            <span class="text-[10px] uppercase tracking-wider font-extrabold text-[var(--to-ink-muted)] hidden sm:inline">Expires in</span>
                                                            <span data-countdown-digits class="inline-flex items-center gap-1">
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
                                                    @endif
                                                    <span class="font-bold text-[var(--to-deep)] tabular-nums">Step {{ $stepIndex }} of 4</span>
                                                </div>
                                            </div>

                                            <!-- Recessed Skeuo Progress Track -->
                                            <div class="skeuo-track h-2.5 rounded-full w-full relative overflow-hidden">
                                                <div class="skeuo-fill {{ $stepIndex < 4 ? 'skeuo-fill-live' : '' }} bar-animate-fill h-full rounded-full"
                                                    data-animate-width="{{ round($progressRatio * 100) }}%"
                                                    style="width: 0%;"></div>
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
                                                            <div class="skeuo-node-active skeuo-node-pulse w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold tabular-nums">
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
                                    @if ($app->status === 'pending')
                                        <div class="p-4 bg-[var(--to-surface-tint)] border border-[var(--to-border)] rounded-2xl text-xs text-[var(--to-ink-secondary)] space-y-1">
                                            <strong class="text-[var(--to-deepest)] block">Awaiting Landlord Review</strong>
                                            <p class="text-[11px] text-[var(--to-ink-muted)]">
                                                The landlord has 72 hours to review and issue a tenancy contract{{ $app->expires_at ? ' (expires ' . $app->expires_at->format('d M Y, h:i A') . ')' : '' }}. If no action is taken, this application expires automatically.
                                            </p>
                                        </div>
                                    @elseif ($app->status === 'contract_offered')
                                        <div class="p-4 bg-[var(--to-ice)]/70 border border-[var(--to-border-strong)] border-l-4 border-l-[var(--to-primary)] rounded-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                            <div class="space-y-0.5">
                                                <h4 class="text-xs font-extrabold text-[var(--to-deepest)]">Tenancy Agreement Ready for Review</h4>
                                                <p class="text-xs text-[var(--to-ink-secondary)]">
                                                    Review the tenancy agreement terms and house rules, then accept within 48 hours{{ $app->expires_at ? ' (by ' . $app->expires_at->format('d M Y, h:i A') . ')' : '' }} to proceed.
                                                </p>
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
                                                <p class="text-xs text-amber-900/90">
                                                    Transfer <strong class="tabular-nums">RM {{ number_format($app->deposit_amount, 2) }}</strong> to the landlord&apos;s account and upload your receipt slip{{ $app->expires_at ? ' before ' . $app->expires_at->format('d M Y, h:i A') : ' within 48 hours' }} to prevent auto-cancellation.
                                                </p>
                                            </div>
                                            <button type="button"
                                                onclick="triggerDepositModal('{{ route('rental.applications.submit_deposit', $app->id) }}', '{{ number_format($app->deposit_amount, 2) }}', {{ json_encode($prop?->bank_name ?? 'Contact Landlord') }}, {{ json_encode($prop?->bank_account_number ?? '-') }}, {{ json_encode($prop?->bank_account_holder ?? ($prop?->landlord?->name ?? '-')) }}, {{ json_encode($prop?->duitnow_qr ? media_url($prop->duitnow_qr) : '') }})"
                                                class="btn-clay-primary px-5 py-2.5 text-xs font-bold rounded-xl flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                                </svg>
                                                <span>Upload Deposit Receipt</span>
                                            </button>
                                        </div>
                                    @elseif ($app->status === 'payment_submitted')
                                        <div class="p-4 {{ $app->isVerificationOverdue() ? 'bg-amber-50/90 border-amber-300' : 'bg-emerald-50/80 border-emerald-200' }} border rounded-2xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs">
                                            <div class="flex items-center gap-2.5">
                                                <svg class="w-5 h-5 {{ $app->isVerificationOverdue() ? 'text-amber-600' : 'text-emerald-700' }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <div>
                                                    <strong class="{{ $app->isVerificationOverdue() ? 'text-amber-950' : 'text-emerald-950' }} block">
                                                        {{ $app->isVerificationOverdue() ? 'Deposit Verification Overdue (48h+)' : 'Deposit Receipt Uploaded' }}
                                                    </strong>
                                                    <span class="text-[11px] {{ $app->isVerificationOverdue() ? 'text-amber-900' : 'text-emerald-900/80' }}">
                                                        @if ($app->isVerificationOverdue())
                                                            Your receipt has been awaiting landlord confirmation for over 48 hours. This application will not auto-cancel to protect your payment &mdash; please chat with the landlord or submit a report if needed.
                                                        @else
                                                            The landlord has been notified to verify your payment slip and officially hand over the room.
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                            @if ($app->deposit_receipt)
                                                <a href="{{ route('rental.applications.deposit_receipt', $app->id) }}"
                                                    onclick="event.preventDefault(); window.openMediaModal(this.href, 'Deposit Receipt Slip')"
                                                    class="btn-clay-soft px-3.5 py-2 text-emerald-900 rounded-xl font-bold text-xs whitespace-nowrap self-start sm:self-center cursor-pointer">
                                                    View Receipt Slip
                                                </a>
                                            @endif
                                        </div>
                                    @elseif ($app->status === 'rejected')
                                        <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-900 space-y-1">
                                            <strong>Application Declined by Landlord</strong>
                                            <p class="text-[11px] text-rose-800">Reason: {{ $app->landlord_notes ?? 'Room slot is no longer available.' }}</p>
                                        </div>
                                    @elseif ($app->status === 'expired')
                                        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs text-slate-800 space-y-1">
                                            <strong>Application Expired</strong>
                                            <p class="text-[11px] text-slate-600">{{ $app->landlord_notes ?? 'This application expired automatically because the action deadline elapsed.' }}</p>
                                        </div>
                                    @elseif ($app->status === 'withdrawn')
                                        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs text-slate-800 space-y-1">
                                            <strong>Application Withdrawn</strong>
                                            <p class="text-[11px] text-slate-600">{{ $app->landlord_notes ?? 'You withdrew this tenancy application.' }}</p>
                                        </div>
                                    @endif

                                    <!-- Footer Links -->
                                    @php
                                        $isSameActiveProperty = !empty($property) && (int) $property->id === (int) ($app->room?->property_id ?? 0);
                                    @endphp
                                    <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-[var(--to-border)]/70 text-xs">
                                        <div class="flex items-center gap-4 flex-wrap">
                                            @if (!$isSameActiveProperty)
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
                                            @endif
                                            @if ($app->isCancellableByStudent())
                                                <button type="button"
                                                    onclick="triggerWithdrawModal('{{ route('rental.applications.withdraw', $app->id) }}', {{ json_encode($prop?->title ?? 'this property') }}, {{ json_encode($app->room?->room_name ?? 'this room') }})"
                                                    class="text-slate-600 hover:text-rose-700 font-bold hover:underline inline-flex items-center gap-1.5 cursor-pointer transition-colors">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                                    </svg>
                                                    <span>Withdraw Application</span>
                                                </button>
                                            @endif
                                        </div>

                                        @if (!in_array($app->status, ['pending', 'contract_offered', 'expired', 'withdrawn']))
                                            <a href="{{ route('rental.applications.contract', $app->id) }}"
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
                                        <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Total Capacity Pool</span>
                                        <p class="text-base font-extrabold text-[var(--to-ink)] mt-0.5 tabular-nums">
                                            {{ $financials['total_shares'] }} {{ Str::plural('Share', $financials['total_shares']) }}
                                        </p>
                                    </div>
                                    <div>
                                        <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Rate Per Share</span>
                                        <p class="text-base font-bold text-[var(--to-ink)] mt-0.5 tabular-nums">
                                            RM {{ number_format($financials['rent_per_share'], 2) }}
                                        </p>
                                    </div>
                                    <div>
                                        <span class="text-[11px] font-bold text-[var(--to-deep)] block">Monthly Rent</span>
                                        <p class="text-base font-extrabold text-[var(--to-deep)] mt-0.5 tabular-nums">
                                            RM {{ number_format($financials['my_monthly_rent'], 2) }}
                                            <span class="text-[11px] font-medium text-[var(--to-ink-muted)] whitespace-nowrap">({{ $financials['my_shares'] }} {{ Str::plural('Share', $financials['my_shares']) }})</span>
                                        </p>
                                    </div>
                                </div>
                                <p class="text-[11px] text-[var(--to-ink-muted)] px-1">
                                    Share formula: Total House Rent (RM {{ number_format($financials['total_house_rent'], 2) }}) &divide; Total Property Capacity ({{ $financials['total_shares'] }} {{ Str::plural('slot', $financials['total_shares']) }}) = RM {{ number_format($financials['rent_per_share'], 2) }} per share.
                                </p>

                                <!-- Rent Status & Billing Schedule (UC019 Submit Rent Receipt) -->
                                <div x-data="{
                                        rentModalOpen: false,
                                        rentMonth: '',
                                        rentMonthLabel: '',
                                        rentAmount: ''
                                    }" class="pt-3 border-t border-[var(--to-border)] space-y-3 text-xs">
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="text-[var(--to-ink-muted)] font-semibold">{{ now()->format('F Y') }} Rent:</span>
                                            @if ($currentRentRecord && $currentRentRecord->isPaid())
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-900 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                                    Paid (Confirmed by Landlord)
                                                </span>
                                            @elseif ($currentRentRecord && $currentRentRecord->status === 'pending')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                    Pending Landlord Verification
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[var(--to-well)] text-[var(--to-ink-secondary)] border border-[var(--to-border)]">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-[var(--to-ink-muted)]"></span>
                                                    Unpaid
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

                                    @if ($rentHistory->isNotEmpty())
                                        <div class="space-y-2">
                                            <p class="text-[11px] font-bold text-[var(--to-ink-secondary)]">Scheduled Monthly Rent Cycles (Notify Landlord After Transfer)</p>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                @foreach ($rentHistory->sortBy('billing_month') as $cycle)
                                                    <div class="p-2.5 rounded-xl bg-white border border-[var(--to-border)] flex items-center justify-between gap-2">
                                                        <div class="min-w-0">
                                                            <p class="font-bold text-[var(--to-deepest)] text-xs truncate">{{ $cycle->formatted_month }}</p>
                                                            <p class="text-[11px] text-[var(--to-ink-muted)] tabular-nums">RM {{ number_format($cycle->amount, 2) }}</p>
                                                        </div>
                                                        @if ($cycle->isPaid())
                                                            <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-bold shrink-0">
                                                                &check; Paid
                                                            </span>
                                                        @elseif ($cycle->status === 'pending')
                                                            <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-bold shrink-0">
                                                                Verifying Slip
                                                            </span>
                                                        @else
                                                            <button type="button"
                                                                @click="rentMonth = '{{ $cycle->billing_month }}'; rentMonthLabel = '{{ $cycle->formatted_month }}'; rentAmount = '{{ $cycle->amount }}'; rentModalOpen = true;"
                                                                class="btn-clay-primary px-3 py-1.5 rounded-lg text-[11px] font-bold cursor-pointer whitespace-nowrap shrink-0">
                                                                Submit Rent Slip
                                                            </button>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Submit Monthly Rent Slip Modal -->
                                    <div x-show="rentModalOpen" x-cloak style="display: none; z-index: 60;"
                                        @keydown.escape.window="rentModalOpen = false"
                                        class="fixed inset-0 flex items-center justify-center bg-[#062C30]/65 backdrop-blur-sm p-4">
                                        <div @click.away="rentModalOpen = false"
                                            class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-[var(--to-border)] space-y-4 max-h-[90vh] overflow-y-auto">
                                            <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-3">
                                                <div>
                                                    <span class="text-[11px] font-bold text-[var(--to-deepest)] bg-[var(--to-ice)] px-2.5 py-0.5 rounded-full border border-[var(--to-border-strong)]">
                                                        Monthly Rent Payment
                                                    </span>
                                                    <h3 class="text-sm font-extrabold text-[var(--to-deepest)] mt-1" x-text="'Submit Receipt — ' + rentMonthLabel"></h3>
                                                </div>
                                                <button type="button" @click="rentModalOpen = false"
                                                    class="btn-clay-soft w-8 h-8 rounded-full flex items-center justify-center text-base font-bold cursor-pointer">&times;</button>
                                            </div>

                                            <div class="skeuo-well p-3.5 rounded-2xl space-y-1.5 text-xs">
                                                <p class="font-bold text-[var(--to-deepest)]">Transfer To Landlord:</p>
                                                <p><span class="text-[var(--to-ink-muted)]">Bank:</span> <strong class="text-[var(--to-ink)]">{{ $property->bank_name ?? 'Contact Landlord' }}</strong></p>
                                                <p><span class="text-[var(--to-ink-muted)]">Account No:</span> <strong class="font-mono text-[var(--to-ink)]">{{ $property->bank_account_number ?? '-' }}</strong></p>
                                                <p><span class="text-[var(--to-ink-muted)]">Account Holder:</span> <strong class="text-[var(--to-ink)]">{{ $property->bank_account_holder ?? ($property->landlord->name ?? '-') }}</strong></p>
                                                @if ($property->duitnow_qr)
                                                    <div class="pt-2">
                                                        <img src="{{ media_url($property->duitnow_qr) }}" alt="DuitNow QR" class="w-32 h-32 object-contain mx-auto rounded-xl border border-[var(--to-border)] bg-white p-1">
                                                    </div>
                                                @endif
                                            </div>

                                            <form action="{{ route('rent.ledger.submit_slip') }}" method="POST" enctype="multipart/form-data" class="space-y-3 text-xs">
                                                @csrf
                                                <input type="hidden" name="room_tenant_id" value="{{ $myTenancy->id }}">
                                                <input type="hidden" name="billing_month" :value="rentMonth">
                                                <input type="hidden" name="amount" :value="rentAmount">

                                                <div>
                                                    <label class="block font-bold text-[var(--to-ink)] mb-1">Payment Method</label>
                                                    <select name="payment_method"
                                                        class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                                        <option value="Online Bank Transfer / DuitNow">Online Bank Transfer / DuitNow</option>
                                                        <option value="Cash Handover">Cash Handover</option>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label class="block font-bold text-[var(--to-ink)] mb-1">Bank Transfer Receipt Slip *</label>
                                                    <input type="file" name="receipt_slip" required accept=".pdf,.jpg,.jpeg,.png,.webp"
                                                        class="skeuo-well w-full text-xs text-[var(--to-ink-secondary)] file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-[var(--to-deep)] file:text-white rounded-xl p-1 cursor-pointer">
                                                    <span class="text-[11px] text-[var(--to-ink-muted)] block mt-1">PDF, JPG, PNG, or WebP (max 5MB). Landlord will be notified via in-app &amp; email.</span>
                                                </div>

                                                <div>
                                                    <label class="block font-bold text-[var(--to-ink)] mb-1">Reference Number / Notes (Optional)</label>
                                                    <input type="text" name="student_notes" maxlength="500"
                                                        placeholder="e.g. Ref #DN20261202991"
                                                        class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                                                </div>

                                                <div class="flex items-center justify-end gap-2 pt-2 border-t border-[var(--to-border)]">
                                                    <button type="button" @click="rentModalOpen = false" class="btn-clay-soft px-4 py-2 font-bold rounded-xl cursor-pointer">Cancel</button>
                                                    <button type="submit" class="btn-clay-primary px-5 py-2 font-bold rounded-xl cursor-pointer">Submit &amp; Notify Landlord</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Assigned Room Specifics -->
                            <div class="space-y-2.5">
                                <h3 class="text-xs font-extrabold text-[var(--to-ink-secondary)]">Assigned Room</h3>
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

                            <!-- House Rules & Important Information -->
                            @if ($property->house_rules || (!empty($property->amenities) && is_array($property->amenities)))
                                <div class="space-y-3 pt-2">
                                    @if (!empty($property->amenities) && is_array($property->amenities))
                                        <div class="space-y-1.5">
                                            <h3 class="text-xs font-extrabold text-[var(--to-ink-secondary)]">Included Facilities</h3>
                                            <div class="flex flex-wrap gap-1.5">
                                                @foreach ($property->amenities as $amenity)
                                                    <span class="px-2.5 py-1 rounded-full bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] text-[11px] font-semibold">
                                                        {{ $amenity }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if ($property->house_rules)
                                        <div class="space-y-1.5">
                                            <h3 class="text-xs font-extrabold text-[var(--to-ink-secondary)]">House Rules &amp; Important Reminders</h3>
                                            <pre class="skeuo-well p-3.5 rounded-2xl text-[11px] text-[var(--to-ink-secondary)] font-mono whitespace-pre-wrap leading-relaxed">{{ $property->house_rules }}</pre>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- Quick Action Buttons -->
                            <div class="pt-4 border-t border-[var(--to-border)] flex flex-wrap items-center gap-2.5">
                                <a href="{{ route('chat.start', ['receiverId' => $property->user_id, 'type' => 'property', 'ref_id' => $property->id]) }}"
                                    class="btn-clay-primary inline-flex items-center gap-1.5 px-4 py-2.5 text-xs font-bold rounded-xl">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    <span>Chat with Landlord</span>
                                </a>

                                @php
                                    $mapsUrl = ($property->latitude && $property->longitude)
                                        ? "https://www.google.com/maps/dir/?api=1&destination={$property->latitude},{$property->longitude}&travelmode=driving"
                                        : 'https://www.google.com/maps/search/?api=1&query=' . urlencode($property->address);
                                @endphp
                                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
                                    class="btn-clay-soft inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs font-bold rounded-xl text-[var(--to-deep)]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>Navigate (Google Maps)</span>
                                </a>

                                @if ($property->verification_document)
                                    <a href="{{ route('properties.verification_document', $property->id) }}"
                                        onclick="event.preventDefault(); window.openMediaModal(this.href, 'Proof of Tenancy Address')"
                                        class="btn-clay-soft inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs font-bold rounded-xl cursor-pointer">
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

    <!-- Withdraw Application Confirmation Modal -->
    <div x-data="{ open: false, url: '', property: '', room: '', reason: '' }"
        @open-withdraw-modal.window="open = true; url = $event.detail.url; property = $event.detail.property; room = $event.detail.room; reason = '';"
        @keydown.escape.window="open = false"
        x-show="open" x-cloak style="display: none; z-index: 65;"
        class="fixed inset-0 flex items-center justify-center bg-[#062C30]/65 backdrop-blur-sm p-4">
        <div @click.away="open = false"
            class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-[var(--to-border)] space-y-4">
            <div class="flex items-start justify-between gap-3 border-b border-[var(--to-border)] pb-3">
                <div>
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-rose-800 bg-rose-50 px-2.5 py-0.5 rounded-full border border-rose-200">
                        Cancel Application
                    </span>
                    <h3 class="text-sm font-extrabold text-[var(--to-deepest)] mt-1.5">Withdraw Tenancy Application?</h3>
                </div>
                <button type="button" @click="open = false"
                    class="btn-clay-soft w-8 h-8 rounded-full flex items-center justify-center text-base font-bold cursor-pointer">&times;</button>
            </div>

            <p class="text-xs text-[var(--to-ink-secondary)] leading-relaxed">
                You are about to withdraw your application for <strong class="text-[var(--to-deepest)]" x-text="room"></strong> at <strong class="text-[var(--to-deepest)]" x-text="property"></strong>. The landlord will be notified and you will be free to apply for other listings.
            </p>

            <form :action="url" method="POST" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-[var(--to-ink)] mb-1">Reason for Withdrawing (Optional)</label>
                    <input type="text" name="reason" x-model="reason" maxlength="300"
                        placeholder="e.g. Found another accommodation closer to campus"
                        class="skeuo-well w-full text-xs text-[var(--to-ink)] rounded-xl focus:ring-[var(--to-primary)] focus:border-[var(--to-primary)]">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-[var(--to-border)]">
                    <button type="button" @click="open = false" class="btn-clay-soft px-4 py-2 font-bold rounded-xl cursor-pointer">Keep Application</button>
                    <button type="submit" class="btn-clay-rose px-5 py-2 font-bold rounded-xl cursor-pointer">Confirm Withdraw</button>
                </div>
            </form>
        </div>
    </div>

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

        function triggerWithdrawModal(url, property, room) {
            window.dispatchEvent(new CustomEvent('open-withdraw-modal', {
                detail: { url: url, property: property, room: room }
            }));
        }

        (function initApplicationCountdowns() {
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

                // Cancel any pending settle timeout
                if (card._flipTimer) clearTimeout(card._flipTimer);
                card.classList.remove('is-flipping');

                // Set up split-flap layers: top reveals next, leaf-top folds prev down, leaf-bottom drops next down
                if (topEl) topEl.textContent = nextVal;
                if (bottomEl) bottomEl.textContent = prevVal;
                if (leafTopEl) leafTopEl.textContent = prevVal;
                if (leafBottomEl) leafBottomEl.textContent = nextVal;

                // Force reflow so animation restarts cleanly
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
