<x-app-layout>
    <style>
        @media print {
            nav, aside, header, #global-page-loader, .print\:hidden {
                display: none !important;
            }
            body, html {
                background: #ffffff !important;
                color: #000000 !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            @page {
                margin: 1.2cm;
                size: A4 portrait;
            }
        }
    </style>
    <div class="py-7 sm:py-8 min-h-screen print:py-0 print:bg-white print:min-h-0">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 print:max-w-none print:p-0 print:m-0 print:space-y-4">

            <!-- Back & Print Header Bar (Hidden during Print) -->
            <div class="flex flex-wrap gap-2 items-center justify-between print:hidden">
                <a href="{{ route(match (Auth::user()->role) { 'admin' => 'admin.properties.all', 'landlord' => 'landlord.applications', default => 'student.accommodation' }) }}"
                    class="btn-clay-soft inline-flex items-center gap-2 text-xs font-bold px-3.5 py-2 rounded-xl">
                    <svg class="w-4 h-4 text-[var(--to-deep)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Back</span>
                </a>

                <div class="flex items-center gap-2">
                    <button type="button" onclick="window.print()"
                        class="btn-clay-dark px-4 py-2 text-xs font-bold rounded-xl inline-flex items-center gap-1.5 cursor-pointer">
                        <svg class="w-4 h-4 text-[var(--to-aqua)]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        <span>Print / Save as PDF</span>
                    </button>
                </div>
            </div>

            <!-- Official Printable Agreement Document Sheet -->
            <article class="card-clay break-words p-4 sm:p-12 space-y-8 print:shadow-none print:border-none print:p-0 print:m-0 print:rounded-none">

                <!-- Header Letterhead -->
                <div class="border-b-2 border-[var(--to-deepest)] pb-6 flex flex-wrap items-start justify-between gap-4 print:border-slate-900">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-[var(--to-deepest)] bg-[var(--to-ice)] px-2.5 py-1 rounded-lg border border-[var(--to-border-strong)] print:bg-white print:border-slate-400">
                                UiTM Non-Resident Accommodation Portal
                            </span>
                        </div>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-[var(--to-ink)] tracking-tight mt-2.5 print:text-slate-900">
                            Digital Residential Tenancy Agreement
                        </h1>
                        <p class="text-xs text-[var(--to-ink-muted)] mt-1">
                            Document Reference: <strong class="text-[var(--to-ink)] font-mono tabular-nums">UITM-NR-AGR-{{ str_pad($application->id, 6, '0', STR_PAD_LEFT) }}</strong>
                        </p>
                    </div>

                    <div class="text-right shrink-0">
                        @if ($application->student_agreed_at)
                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-900 border border-emerald-300 text-xs font-bold px-3 py-1 rounded-full">
                                <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                                Signed
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-900 border border-amber-300 text-xs font-bold px-3 py-1 rounded-full">
                                {{ $issued ? 'Issued · Unsigned' : 'Preview · Not issued' }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Summary Meta Grid -->
                <div class="skeuo-well grid grid-cols-1 sm:grid-cols-2 gap-4 p-5 rounded-2xl text-xs print:bg-slate-50 print:shadow-none print:border-slate-300">
                    <div>
                        <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Landlord (Lessor)</span>
                        <strong class="text-[var(--to-ink)] text-sm block mt-0.5">{{ $application->room?->property?->landlord?->name ?? 'Verified Landlord' }}</strong>
                        <p class="text-[var(--to-ink-muted)] mt-0.5">{{ $application->room?->property?->landlord?->email }} ({{ $application->room?->property?->landlord?->phone_number ?? '-' }})</p>
                    </div>

                    <div>
                        <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Tenant (Lessee)</span>
                        <strong class="text-[var(--to-ink)] text-sm block mt-0.5">{{ $application->student?->name ?? 'Enrolled Student' }}</strong>
                        <p class="text-[var(--to-ink-muted)] mt-0.5">Student ID: <span class="tabular-nums">{{ $application->student?->student_id ?? '-' }}</span> ({{ $application->student?->email }})</p>
                    </div>

                    <div class="pt-3 border-t border-[var(--to-border)]">
                        <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Current property and room</span>
                        <p class="font-extrabold text-[var(--to-ink)] mt-0.5">{{ $application->room?->room_name }} ({{ $application->is_private ? 'Private Room' : 'Shared Slot' }})</p>
                        <p class="text-[var(--to-ink-muted)] mt-0.5">Current listing · {{ $application->room?->property?->title }} &mdash; {{ $application->room?->property?->address }}</p>
                    </div>

                    <div class="pt-3 border-t border-[var(--to-border)]">
                        <span class="text-[11px] font-semibold text-[var(--to-ink-muted)] block">Tenancy Dates &amp; Security Deposit
                            @if ($application->agreed_rent !== null)
                                <span class="block">Offer version {{ $application->offer_version }} · Monthly rent RM {{ number_format($application->agreed_rent, 2) }}</span>
                            @endif</span>
                        <p class="font-extrabold text-[var(--to-ink)] mt-0.5 tabular-nums">
                            {{ $application->check_in_date?->format('d M Y') }} to {{ $application->check_out_date?->format('d M Y') }}
                        </p>
                        <p class="text-[var(--to-ink-secondary)] mt-0.5 tabular-nums">
                            Security Deposit: <strong class="text-[var(--to-deepest)]">RM {{ number_format($application->deposit_amount, 2) }}</strong>
                            ({{ ucfirst(str_replace('_', ' ', $application->deposit_status)) }})
                        </p>
                    </div>
                </div>

                <!-- Full Contract Agreement Body Text -->
                <div class="prose prose-slate max-w-none text-xs leading-relaxed text-[var(--to-ink)] bg-white p-6 rounded-2xl border border-[var(--to-border)] shadow-inner whitespace-pre-line font-mono print:border-slate-200 print:shadow-none">
{{ $terms }}
                </div>

                <!-- Digital Signatures Audit Trail Box -->
                <div class="border-t-2 border-[var(--to-deepest)] pt-6 space-y-4 print:border-slate-900">
                    <h2 class="text-xs font-extrabold text-[var(--to-ink)]">
                        Electronic Execution &amp; Digital Consent Record
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Landlord Execution -->
                        <div class="p-4 bg-[var(--to-surface-tint)] border border-[var(--to-border)] rounded-2xl space-y-2 print:bg-white">
                            <span class="text-[11px] font-bold text-[var(--to-deep)] block">Landlord Authorization</span>
                            <div class="h-10 flex items-center">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-6 h-6 rounded-full bg-[var(--to-deep)] text-white flex items-center justify-center shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <div>
                                        <strong class="text-xs text-[var(--to-ink)] block">{{ $application->room?->property?->landlord?->name }}</strong>
                                        <span class="text-[11px] text-[var(--to-ink-muted)]">Authorized Housing Provider</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-[11px] text-[var(--to-ink-secondary)] space-y-0.5 pt-1">
                                <p>Status: <strong class="text-emerald-800">{{ $issued ? 'Contract issued' : 'Preview only' }}</strong></p>
                                <p class="tabular-nums">Application created: {{ $application->created_at->setTimezone('Asia/Kuala_Lumpur')->format('d M Y, h:i A') }}</p>
                            </div>
                        </div>

                        <!-- Student Execution -->
                        <div class="p-4 bg-emerald-50/50 border border-emerald-200 rounded-2xl space-y-2 print:bg-white">
                            <span class="text-[11px] font-bold text-emerald-800 block">Student Electronic Acceptance</span>
                            <div class="h-10 flex items-center">
                                @if ($application->student_agreed_at)
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                        <div>
                                            <strong class="text-xs text-[var(--to-ink)] block">{{ $application->student_signature_name ?: $application->student?->name }}</strong>
                                            <span class="text-[11px] text-[var(--to-ink-muted)] font-mono tabular-nums">Student ID: {{ $application->student?->student_id ?? '-' }}</span>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-[var(--to-ink-muted)] italic text-xs">{{ $openOffer ? 'Pending student review' : 'No signature recorded' }}</span>
                                @endif
                            </div>
                            <div class="text-[11px] text-[var(--to-ink-secondary)] space-y-0.5 pt-1">
                                @if ($application->student_agreed_at)
                                    <p class="tabular-nums">Accepted At: <strong class="text-emerald-800">{{ $application->student_agreed_at->setTimezone('Asia/Kuala_Lumpur')->format('d M Y, h:i A') }}</strong></p>
                                    <p class="text-[10px] text-[var(--to-ink-muted)] font-mono">Signer IP: {{ $application->student_agreed_ip ?? 'Secured Web Session' }} (Authenticated UiTM Student Account)</p>
                                @else
                                    <p class="text-amber-800 font-bold">{{ $openOffer ? 'Awaiting Electronic Consent' : 'Unavailable for signature' }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Deposit Status Footer -->
                    <div class="skeuo-well p-3.5 rounded-xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs print:bg-slate-50 print:shadow-none">
                        <span class="text-[var(--to-ink-secondary)]">
                            Deposit Verification Status:
                            <strong class="capitalize font-extrabold text-[var(--to-ink)]">{{ str_replace('_', ' ', $application->deposit_status) }}</strong>
                            @if ($application->deposit_verified_at)
                                &mdash; Verified on <span class="tabular-nums">{{ $application->deposit_verified_at->setTimezone('Asia/Kuala_Lumpur')->format('d M Y, h:i A') }}</span>
                            @endif
                        </span>

                        @if ($application->deposit_receipt)
                            <a href="{{ route('rental.applications.deposit_receipt', $application->id) }}"
                                onclick="event.preventDefault(); window.openMediaModal(this.href, 'Verified Deposit Receipt')"
                                class="text-[var(--to-deep)] hover:text-[var(--to-primary)] font-bold hover:underline inline-flex items-center gap-1 print:hidden cursor-pointer">
                                <span>View Verified Receipt Slip</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>

                @if ($openOffer && Auth::id() === $application->student_id)
                    <!-- Student Agreement Execution Action Box (Hidden during Print) -->
                    <div x-data="{
                            consentAgreed: false,
                            showConfirmModal: false,
                            submitting: false
                        }"
                        class="mt-8 pt-6 border-t border-[var(--to-border)] print:hidden space-y-4">

                        <form x-ref="signForm" action="{{ route('rental.applications.sign', $application->id) }}" method="POST"
                            @submit.prevent="if (consentAgreed && !submitting) showConfirmModal = true"
                            class="space-y-4">
                            @csrf
                            <input type="hidden" name="signature_name" value="{{ Auth::user()->name }}">
                            <input type="hidden" name="offer_version" value="{{ $application->offer_version }}">
                            <input type="hidden" name="consent_agreed" value="1">

                            <label class="flex items-start gap-3 p-4 bg-[var(--to-ice)]/65 hover:bg-[var(--to-ice)] border-2 border-[var(--to-border-strong)] rounded-2xl cursor-pointer transition-colors">
                                <input type="checkbox" x-model="consentAgreed" required
                                    class="mt-1 rounded border-[var(--to-border-strong)] text-[var(--to-primary)] focus:ring-[var(--to-primary)] w-4 h-4 cursor-pointer">
                                <span class="text-xs sm:text-sm text-[var(--to-ink)] font-medium leading-relaxed">
                                    I confirm that I have read, understood, and voluntarily agree to all the terms, house rules, payment schedules, and any additional conditions stipulated above.
                                </span>
                            </label>

                            <div class="flex items-center justify-end gap-3 pt-3 border-t border-[var(--to-border)]">
                                <a href="{{ route('student.accommodation') }}"
                                    class="btn-clay-soft px-5 py-2.5 font-bold text-xs sm:text-sm rounded-xl cursor-pointer">
                                    Cancel
                                </a>
                                <button type="button"
                                    @click="if (consentAgreed) showConfirmModal = true"
                                    :disabled="!consentAgreed"
                                    :class="{'opacity-50 cursor-not-allowed': !consentAgreed, 'cursor-pointer': consentAgreed}"
                                    class="btn-clay-primary px-6 py-2.5 font-bold text-xs sm:text-sm rounded-xl flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Accept &amp; Execute Agreement</span>
                                </button>
                            </div>
                        </form>

                        <!-- Confirmation Modal -->
                        <div x-show="showConfirmModal" x-cloak style="display: none;"
                            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#062C30]/65 backdrop-blur-sm"
                            @keydown.escape.window="if (!submitting) showConfirmModal = false">

                            <div @click.away="if (!submitting) showConfirmModal = false"
                                class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-[var(--to-border)] space-y-5 max-h-[90vh] overflow-y-auto"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95">

                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)] flex items-center justify-center shrink-0">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                    </div>
                                    <div class="space-y-1">
                                        <h3 class="text-base font-extrabold text-[var(--to-ink)] tracking-tight">
                                            Confirm Tenancy Agreement Execution
                                        </h3>
                                        <p class="text-xs text-[var(--to-ink-muted)] leading-relaxed">
                                            Are you sure you want to electronically accept this Tenancy Agreement? This constitutes a legally binding commitment.
                                        </p>
                                    </div>
                                </div>

                                <div class="skeuo-well p-4 rounded-2xl space-y-2.5 text-xs">
                                    <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-2">
                                        <span class="text-[var(--to-ink-muted)] font-medium">Tenant Signatory</span>
                                        <strong class="text-[var(--to-ink)]">{{ Auth::user()->name }}</strong>
                                    </div>
                                    <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-2">
                                        <span class="text-[var(--to-ink-muted)] font-medium">UiTM Student ID</span>
                                        <strong class="text-[var(--to-ink)] font-mono tabular-nums">{{ $application->student?->student_id ?? '-' }}</strong>
                                    </div>
                                    <div class="flex items-center justify-between border-b border-[var(--to-border)] pb-2">
                                        <span class="text-[var(--to-ink-muted)] font-medium">Demised Unit</span>
                                        <strong class="text-[var(--to-deepest)]">{{ $application->room?->room_name }}</strong>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-[var(--to-ink-muted)] font-medium">Required Security Deposit</span>
                                        <strong class="text-[var(--to-deep)] font-extrabold text-sm tabular-nums">RM {{ number_format($application->deposit_amount, 2) }}</strong>
                                    </div>
                                </div>

                                <div class="p-3 bg-[var(--to-ice)]/65 border border-[var(--to-border-strong)] rounded-xl flex items-start gap-2.5 text-xs text-[var(--to-deepest)] leading-relaxed">
                                    <svg class="w-4 h-4 text-[var(--to-deep)] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>
                                        Your electronic acceptance, timestamp, and IP address will be archived in compliance with the Malaysian Electronic Commerce Act 2006.
                                    </span>
                                </div>

                                <div class="flex items-center justify-end gap-3 pt-3 border-t border-[var(--to-border)]">
                                    <button type="button" @click="showConfirmModal = false" :disabled="submitting"
                                        class="btn-clay-soft px-5 py-2.5 font-bold text-xs sm:text-sm rounded-xl cursor-pointer">
                                        Review Again
                                    </button>
                                    <button type="button"
                                        @click="submitting = true; $refs.signForm.submit()"
                                        :disabled="submitting"
                                        :class="{'opacity-75 cursor-wait': submitting, 'cursor-pointer': !submitting}"
                                        class="btn-clay-primary px-6 py-2.5 font-bold text-xs sm:text-sm rounded-xl flex items-center gap-2">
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
                                        <span x-text="submitting ? 'Executing Agreement...' : 'Yes, Execute Agreement'"></span>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                @endif
            </article>

        </div>
    </div>
</x-app-layout>
