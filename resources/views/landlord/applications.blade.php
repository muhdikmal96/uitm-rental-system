<x-app-layout>
    <div class="py-7 sm:py-8 min-h-screen" x-data="{
            statusFilter: 'all',
            hasLiveUpdate: false,
            loadedAtTs: {{ time() }},
            init() {
                const checkUpdates = async () => {
                    if (document.visibilityState !== 'visible') return;
                    try {
                        const res = await fetch(`{{ route('rental.applications.liveCheck') }}?scope=landlord&since_ts=${this.loadedAtTs}`, {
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
        }">

        <!-- Live Application Status Floating Pill -->
        <div x-show="hasLiveUpdate" x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="fixed top-20 left-1/2 -translate-x-1/2 z-40">
            <button type="button" @click="window.location.reload()"
                class="btn-clay-primary px-4 py-2 rounded-full text-xs font-bold shadow-xl flex items-center gap-2 cursor-pointer">
                <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                <span>New application activity · Refresh</span>
            </button>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Hero Header -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 sm:p-7 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="relative z-10">
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/15 text-white border border-white/25">Landlord Portal</span>
                        <span class="text-xs text-[var(--to-aqua)] font-medium">Tenancy Review Queue</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">Rental Applications</h1>
                    <p class="text-xs sm:text-sm text-[var(--to-ice)]/85 mt-1">
                        Review student room applications, issue tenancy agreements, verify deposit slips, or decline requests.
                    </p>
                </div>
                <div class="relative z-10 flex items-center gap-2.5 shrink-0">
                    <a href="{{ route('landlord.properties') }}" class="btn-clay-soft px-4 py-2.5 text-xs font-bold rounded-xl">
                        Back to Listed Properties
                    </a>
                </div>
            </section>

            @php
                $activeStatuses = ['pending', 'contract_offered', 'awaiting_deposit', 'payment_submitted'];
                $activeCount = $applications->whereIn('status', $activeStatuses)->count();
                $approvedCount = $applications->where('status', 'approved')->count();
                $closedCount = $applications->whereIn('status', ['rejected', 'withdrawn', 'expired'])->count();
            @endphp

            <!-- Filter Tabs -->
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="statusFilter = 'all'"
                    :class="statusFilter === 'all' ? 'bg-[var(--to-deepest)] text-white shadow-sm' : 'bg-white text-[var(--to-ink-secondary)] border border-[var(--to-border)] hover:bg-[var(--to-well)]'"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold transition-colors cursor-pointer">
                    All ({{ $applications->count() }})
                </button>
                <button type="button" @click="statusFilter = 'active'"
                    :class="statusFilter === 'active' ? 'bg-[var(--to-deepest)] text-white shadow-sm' : 'bg-white text-[var(--to-ink-secondary)] border border-[var(--to-border)] hover:bg-[var(--to-well)]'"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold transition-colors cursor-pointer">
                    Action Required / Active ({{ $activeCount }})
                </button>
                <button type="button" @click="statusFilter = 'approved'"
                    :class="statusFilter === 'approved' ? 'bg-[var(--to-deepest)] text-white shadow-sm' : 'bg-white text-[var(--to-ink-secondary)] border border-[var(--to-border)] hover:bg-[var(--to-well)]'"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold transition-colors cursor-pointer">
                    Approved ({{ $approvedCount }})
                </button>
                <button type="button" @click="statusFilter = 'closed'"
                    :class="statusFilter === 'closed' ? 'bg-[var(--to-deepest)] text-white shadow-sm' : 'bg-white text-[var(--to-ink-secondary)] border border-[var(--to-border)] hover:bg-[var(--to-well)]'"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold transition-colors cursor-pointer">
                    Declined / Closed ({{ $closedCount }})
                </button>
            </div>

            <!-- Applications List -->
            <section class="card-clay p-5 sm:p-6">
                @if ($applications->isEmpty())
                    <div class="py-12 text-center space-y-2">
                        <p class="text-sm font-bold text-[var(--to-ink)]">No rental applications received yet</p>
                        <p class="text-xs text-[var(--to-ink-muted)] max-w-md mx-auto">
                            Once students apply for vacant rooms in your verified listings, their applications will appear here for review.
                        </p>
                    </div>
                @else
                    <div class="divide-y divide-[var(--to-border)]/70">
                        @foreach ($applications as $app)
                            @php
                                $bucket = in_array($app->status, $activeStatuses, true)
                                    ? 'active'
                                    : ($app->status === 'approved' ? 'approved' : 'closed');
                                $suggestedDeposit = $app->deposit_amount > 0
                                    ? $app->deposit_amount
                                    : ($app->room?->price ?? (($app->room?->property?->monthly_rent ?? 0) / max(1, $app->room?->property?->room_count ?: 1)));
                            @endphp
                            <div x-show="statusFilter === 'all' || statusFilter === '{{ $bucket }}'"
                                class="py-4 first:pt-1 last:pb-1 flex flex-col md:flex-row md:items-center md:justify-between gap-4 text-xs">
                                <div class="space-y-1.5 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded-md bg-[var(--to-well)] text-[var(--to-ink-secondary)]">
                                            #APP-{{ str_pad((string) $app->id, 4, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <strong class="text-sm text-[var(--to-deepest)] font-extrabold">{{ $app->student?->name ?? 'Enrolled Student' }}</strong>
                                        @if ($app->status === 'pending')
                                            <span class="bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold px-2 py-0.5 rounded-md">Pending Review</span>
                                        @elseif ($app->status === 'contract_offered')
                                            <span class="bg-slate-100 text-slate-700 text-[10px] font-bold px-2 py-0.5 rounded-md">Awaiting Signature</span>
                                        @elseif ($app->status === 'awaiting_deposit')
                                            <span class="bg-[var(--to-ice)] text-[var(--to-deepest)] text-[10px] font-bold px-2 py-0.5 rounded-md">Awaiting Deposit</span>
                                        @elseif ($app->status === 'payment_submitted')
                                            <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold px-2 py-0.5 rounded-md">Verify Deposit</span>
                                        @elseif ($app->status === 'approved')
                                            <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold px-2 py-0.5 rounded-md">Approved</span>
                                        @else
                                            <span class="bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-bold px-2 py-0.5 rounded-md">{{ ucfirst($app->status) }}</span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-[var(--to-ink-muted)]">
                                        <span class="font-semibold text-[var(--to-ink-secondary)]">{{ $app->room?->room_name ?? 'Room' }}</span>
                                        ({{ $app->is_private ? 'Private' : 'Shared' }})
                                        &middot; {{ $app->room?->property?->title ?? 'Property' }}
                                        &middot; {{ $app->check_in_date ? $app->check_in_date->format('d M Y') : '-' }} &ndash; {{ $app->check_out_date ? $app->check_out_date->format('d M Y') : '-' }}
                                    </p>
                                    @if ($app->student_notes)
                                        <p class="text-[11px] text-[var(--to-ink-secondary)] italic">"{{ $app->student_notes }}"</p>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    <a href="{{ route('rental.applications.contract', $app->id) }}"
                                        class="px-3 py-1.5 rounded-xl border border-[var(--to-border)] bg-white hover:bg-[var(--to-well)] text-[var(--to-ink-secondary)] font-bold text-xs">
                                        Contract
                                    </a>
                                    <a href="{{ route('chat.start', ['receiverId' => $app->student_id, 'type' => 'property', 'ref_id' => $app->room?->property_id]) }}"
                                        class="px-3 py-1.5 rounded-xl border border-[var(--to-border-strong)] bg-white hover:bg-[var(--to-ice)] text-[var(--to-deep)] font-bold text-xs">
                                        Chat
                                    </a>

                                    @if (in_array($app->status, $activeStatuses, true))
                                        <button type="button"
                                            @click="$dispatch('open-reject-modal', { url: '{{ route('rental.applications.reject', $app->id) }}', student: {{ json_encode($app->student?->name ?? 'Student') }}, room: {{ json_encode($app->room?->room_name ?? 'Room') }} })"
                                            class="px-3 py-1.5 text-rose-700 hover:bg-rose-50 font-bold text-xs rounded-xl cursor-pointer">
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
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <!-- Issue Contract Modal -->
        <div x-data="{ open: false, actionUrl: '', studentName: '', roomName: '', propertyTitle: '', depositAmount: '', houseRules: '', contractTerms: '' }"
            @open-contract-modal.window="open = true; actionUrl = $event.detail.url; studentName = $event.detail.student; roomName = $event.detail.room; propertyTitle = $event.detail.property; depositAmount = $event.detail.deposit; houseRules = $event.detail.rules || ''; contractTerms = $event.detail.contract || '';"
            @keydown.escape.window="open = false" x-show="open" x-cloak style="display: none; z-index: 60;"
            class="fixed inset-0 flex items-center justify-center bg-[#062C30]/65 backdrop-blur-sm p-4">
            <div @click.away="open = false" class="bg-white rounded-3xl max-w-xl w-full p-6 shadow-2xl border border-[var(--to-border)] space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-3">
                    <div>
                        <h3 class="text-base font-extrabold text-[var(--to-ink)]">Issue Tenancy Contract</h3>
                        <p class="text-xs text-[var(--to-ink-muted)]" x-text="studentName + ' · ' + roomName + ' (' + propertyTitle + ')'"></p>
                    </div>
                    <button type="button" @click="open = false" class="text-[var(--to-ink-muted)] hover:text-[var(--to-ink)] cursor-pointer text-sm font-bold">&times;</button>
                </div>
                <form :action="actionUrl" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-[var(--to-ink)] mb-1">Security Deposit (RM) *</label>
                        <input type="number" step="0.01" min="0" name="deposit_amount" x-model="depositAmount" required class="skeuo-well w-full rounded-xl p-2.5 text-xs">
                    </div>
                    <div>
                        <label class="block font-bold text-[var(--to-ink)] mb-1">House Rules *</label>
                        <textarea name="house_rules" x-model="houseRules" rows="4" required class="skeuo-well w-full rounded-xl p-2.5 text-xs"></textarea>
                    </div>
                    <div>
                        <label class="block font-bold text-[var(--to-ink)] mb-1">Additional Contract Terms</label>
                        <textarea name="contract_terms" x-model="contractTerms" rows="3" class="skeuo-well w-full rounded-xl p-2.5 text-xs" placeholder="Optional custom tenancy clauses..."></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2 border-t border-[var(--to-border)]">
                        <button type="button" @click="open = false" class="btn-clay-soft px-4 py-2 rounded-xl font-bold text-xs cursor-pointer">Cancel</button>
                        <button type="submit" class="btn-clay-dark px-5 py-2 rounded-xl font-bold text-xs cursor-pointer">Send Contract Offer</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Verify Deposit Modal (Signature Claymorphism + Top Wash) -->
        <div x-data="{ open: false, verifyUrl: '', rejectUrl: '', studentName: '', roomName: '', deposit: '', receipt: '', paidAt: '' }"
            @open-verify-deposit-modal.window="open = true; verifyUrl = $event.detail.url; rejectUrl = $event.detail.reject_url; studentName = $event.detail.student; roomName = $event.detail.room; deposit = $event.detail.deposit; receipt = $event.detail.receipt; paidAt = $event.detail.paid_at;"
            @keydown.escape.window="open = false" x-show="open" x-cloak style="display: none; z-index: 75;"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 flex items-center justify-center bg-[#062C30]/55 backdrop-blur-md p-4">
            <div @click.away="open = false"
                x-show="open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="card-clay relative rounded-[1.75rem] max-w-lg w-full overflow-hidden shadow-2xl">
                <!-- Teal Atmospheric Top Wash -->
                <div class="pointer-events-none absolute inset-x-0 top-0 h-28"
                    style="background: linear-gradient(180deg, rgba(15, 163, 168, 0.14) 0%, rgba(15, 163, 168, 0.04) 55%, transparent 100%);"></div>

                <!-- Floating Close Button -->
                <button type="button" @click="open = false" aria-label="Close modal"
                    class="absolute top-4 right-4 z-10 w-8 h-8 rounded-full bg-white/80 hover:bg-[var(--to-well)] border border-[var(--to-border)]/70 text-[var(--to-ink-muted)] hover:text-[var(--to-deepest)] flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="relative p-6 sm:p-7 space-y-4">
                    <div class="pr-8">
                        <h3 class="text-base font-extrabold tracking-tight text-[var(--to-ink)]">Verify Security Deposit</h3>
                        <p class="text-xs text-[var(--to-ink-muted)] mt-0.5" x-text="studentName + ' · ' + roomName + ' · RM ' + deposit"></p>
                    </div>
                    <template x-if="receipt">
                        <a :href="receipt"
                            @click.prevent="window.openMediaModal(receipt, 'Deposit Receipt Slip')"
                            class="block rounded-2xl overflow-hidden border border-[var(--to-border)] bg-[var(--to-well)] cursor-zoom-in">
                            <img :src="receipt" alt="Deposit Receipt" class="max-h-64 w-full object-contain">
                        </a>
                    </template>
                    <div class="grid grid-cols-2 gap-3 pt-2">
                        <form :action="rejectUrl" method="POST"
                            @submit.prevent="open = false; window.openConfirmDialog({ title: 'Reject Deposit Slip', message: 'Reject deposit slip from \'' + studentName + '\' and ask them to re-upload a clear receipt?', confirmText: 'Reject Slip', tone: 'rose', onConfirm: () => $el.submit() })">
                            @csrf
                            <input type="hidden" name="reason" value="Deposit slip could not be verified. Please re-upload a clear receipt.">
                            <button type="submit" class="btn-clay-rose w-full py-2.5 px-4 rounded-xl font-bold text-xs cursor-pointer">Reject Slip</button>
                        </form>
                        <form :action="verifyUrl" method="POST">
                            @csrf
                            <button type="submit" class="btn-clay-primary w-full py-2.5 px-4 rounded-xl font-bold text-xs cursor-pointer">Confirm &amp; Approve</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Decline Application Modal (Signature Claymorphism + Rose Top Wash) -->
        <div x-data="{ open: false, actionUrl: '', studentName: '', roomName: '', reason: '' }"
            @open-reject-modal.window="open = true; actionUrl = $event.detail.url; studentName = $event.detail.student; roomName = $event.detail.room; reason = '';"
            @keydown.escape.window="open = false" x-show="open" x-cloak style="display: none; z-index: 75;"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 flex items-center justify-center bg-[#062C30]/55 backdrop-blur-md p-4">
            <div @click.away="open = false"
                x-show="open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="card-clay relative rounded-[1.75rem] max-w-[420px] w-full overflow-hidden shadow-2xl">
                <!-- Rose Atmospheric Top Wash -->
                <div class="pointer-events-none absolute inset-x-0 top-0 h-28"
                    style="background: linear-gradient(180deg, rgba(244, 63, 94, 0.14) 0%, rgba(244, 63, 94, 0.04) 55%, transparent 100%);"></div>

                <!-- Floating Close Button -->
                <button type="button" @click="open = false" aria-label="Close modal"
                    class="absolute top-4 right-4 z-10 w-8 h-8 rounded-full bg-white/80 hover:bg-[var(--to-well)] border border-[var(--to-border)]/70 text-[var(--to-ink-muted)] hover:text-[var(--to-deepest)] flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="relative px-7 pt-8 pb-7">
                    <!-- Centered Tinted Squircle Icon Badge -->
                    <div class="mx-auto mb-4 w-14 h-14 rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-600 flex items-center justify-center shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>

                    <div class="text-center">
                        <h3 class="text-lg font-extrabold tracking-tight text-[var(--to-ink)]">Decline Application</h3>
                        <p class="mt-1.5 text-[13px] text-[var(--to-ink-secondary)] leading-relaxed"
                            x-text="'Declining ' + studentName + ' for ' + roomName"></p>
                    </div>

                    <form :action="actionUrl" method="POST" class="mt-5 space-y-5 text-xs">
                        @csrf
                        <div class="text-left">
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-[var(--to-ink-muted)] mb-1.5">
                                Reason for Declining <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="landlord_notes" x-model="reason" rows="3" required
                                class="skeuo-well w-full rounded-2xl p-3.5 text-xs text-[var(--to-deepest)] focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 leading-relaxed"
                                placeholder="Provide a brief reason for declining..."></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-3 pt-1">
                            <button type="button" @click="open = false" class="btn-clay-soft py-2.5 px-4 rounded-xl font-bold text-xs cursor-pointer">Cancel</button>
                            <button type="submit" :disabled="!reason.trim()" class="btn-clay-rose py-2.5 px-4 rounded-xl font-bold text-xs cursor-pointer disabled:opacity-50">Confirm Decline</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
