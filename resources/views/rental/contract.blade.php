<x-app-layout>
    <style>
        @media print {
            nav, header, #global-page-loader, .print\:hidden {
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
    <div class="py-8 bg-slate-100 min-h-screen print:py-0 print:bg-white print:min-h-0">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 print:max-w-none print:p-0 print:m-0 print:space-y-4">

            <!-- Back & Print Header Bar (Hidden during Print) -->
            <div class="flex items-center justify-between print:hidden">
                <a href="{{ Auth::user()->role === 'landlord' ? route('landlord.properties') : route('student.accommodation') }}"
                    class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-[#3b0764] bg-white px-3.5 py-2 rounded-xl shadow-xs border border-slate-200 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Back</span>
                </a>

                <div class="flex items-center gap-2">
                    <button type="button" onclick="window.print()"
                        class="px-4 py-2 bg-[#3b0764] hover:bg-[#2e0550] text-white text-xs font-bold rounded-xl shadow transition inline-flex items-center gap-1.5 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        <span>Print / Save as PDF</span>
                    </button>
                </div>
            </div>

            <!-- Official Printable Agreement Document Sheet -->
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200/90 p-8 sm:p-12 space-y-8 print:shadow-none print:border-none print:p-0 print:m-0 print:rounded-none">

                <!-- Header Letterhead -->
                <div class="border-b-2 border-slate-900 pb-6 flex items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-black tracking-widest uppercase text-[#3b0764] bg-purple-50 px-2.5 py-1 rounded border border-purple-200">
                                UiTM Non-Resident Accommodation Portal
                            </span>
                        </div>
                        <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight mt-2 uppercase">
                            Digital Residential Tenancy Agreement
                        </h1>
                        <p class="text-xs text-slate-500 mt-1">
                            Document Reference: <strong class="text-slate-800">UITM-NR-AGR-{{ str_pad($application->id, 6, '0', STR_PAD_LEFT) }}</strong>
                        </p>
                    </div>

                    <div class="text-right">
                        @if ($application->student_agreed_at)
                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-300 text-[11px] font-black px-3 py-1 rounded-full uppercase">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                                Legally Executed
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-800 border border-amber-300 text-[11px] font-black px-3 py-1 rounded-full uppercase">
                                Draft Agreement
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Summary Meta Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 p-5 rounded-2xl border border-slate-200/80 text-xs">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Landlord (Lessor)</span>
                        <strong class="text-slate-900 text-sm block mt-0.5">{{ $application->room?->property?->landlord?->name ?? 'Verified Landlord' }}</strong>
                        <p class="text-slate-500 mt-0.5">{{ $application->room?->property?->landlord?->email }} &bull; {{ $application->room?->property?->landlord?->phone_number ?? '-' }}</p>
                    </div>

                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Tenant (Lessee)</span>
                        <strong class="text-slate-900 text-sm block mt-0.5">{{ $application->student?->name ?? 'Enrolled Student' }}</strong>
                        <p class="text-slate-500 mt-0.5">Student ID: {{ $application->student?->student_id ?? '-' }} &bull; {{ $application->student?->email }}</p>
                    </div>

                    <div class="pt-2 border-t border-slate-200">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Demised Property & Room</span>
                        <p class="font-extrabold text-slate-800 mt-0.5">{{ $application->room?->room_name }} ({{ $application->is_private ? 'Private Room' : 'Shared Slot' }})</p>
                        <p class="text-slate-500 mt-0.5">{{ $application->room?->property?->title }} — {{ $application->room?->property?->address }}</p>
                    </div>

                    <div class="pt-2 border-t border-slate-200">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Tenancy Dates & Security Deposit</span>
                        <p class="font-extrabold text-slate-800 mt-0.5">
                            {{ $application->check_in_date?->format('d M Y') }} &rarr; {{ $application->check_out_date?->format('d M Y') }}
                        </p>
                        <p class="text-slate-600 mt-0.5">
                            Security Deposit: <strong class="text-[#3b0764]">RM {{ number_format($application->deposit_amount, 2) }}</strong>
                            ({{ ucfirst($application->deposit_status) }})
                        </p>
                    </div>
                </div>

                <!-- Full Contract Agreement Body Text -->
                <div class="prose prose-slate max-w-none text-xs leading-relaxed font-sans text-slate-800 bg-white p-6 rounded-2xl border border-slate-100 shadow-inner whitespace-pre-line font-mono">
{{ $terms }}
                </div>

                <!-- Digital Signatures Audit Trail Box -->
                <div class="border-t-2 border-slate-900 pt-6 space-y-4">
                    <h3 class="text-xs font-black uppercase text-slate-900 tracking-wider">
                        Electronic Execution & Digital Consent Record
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Landlord Execution -->
                        <div class="p-4 bg-purple-50/50 border border-purple-200 rounded-2xl space-y-2">
                            <span class="text-[10px] font-bold uppercase text-purple-700 tracking-wider block">Landlord Authorization</span>
                            <div class="h-10 flex items-center">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-[#3b0764] text-white flex items-center justify-center font-black text-xs">✓</div>
                                    <div>
                                        <strong class="text-xs text-slate-900 block">{{ $application->room?->property?->landlord?->name }}</strong>
                                        <span class="text-[10px] text-slate-500">Authorized Housing Provider</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-[11px] text-slate-600 space-y-0.5 pt-1">
                                <p>Status: <strong class="text-emerald-700">Contract Issued & Pre-Approved</strong></p>
                                <p>Date: {{ $application->created_at->setTimezone('Asia/Kuala_Lumpur')->format('d M Y, h:i A') }}</p>
                            </div>
                        </div>

                        <!-- Student Execution -->
                        <div class="p-4 bg-emerald-50/50 border border-emerald-200 rounded-2xl space-y-2">
                            <span class="text-[10px] font-bold uppercase text-emerald-700 tracking-wider block">Student Electronic Acceptance</span>
                            <div class="h-10 flex items-center">
                                @if ($application->student_agreed_at)
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center font-black text-xs">✓</div>
                                        <div>
                                            <strong class="text-xs text-slate-900 block">{{ $application->student_signature_name ?: $application->student?->name }}</strong>
                                            <span class="text-[10px] text-slate-500 font-mono">Student ID: {{ $application->student?->student_id ?? '-' }}</span>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-slate-400 italic text-xs">Pending student review & electronic consent</span>
                                @endif
                            </div>
                            <div class="text-[11px] text-slate-600 space-y-0.5 pt-1">
                                @if ($application->student_agreed_at)
                                    <p>Accepted At: <strong class="text-emerald-800">{{ $application->student_agreed_at->setTimezone('Asia/Kuala_Lumpur')->format('d M Y, h:i A') }}</strong></p>
                                    <p class="text-[10px] text-slate-500 font-mono">Signer IP: {{ $application->student_agreed_ip ?? 'Secured Web Session' }} &bull; Authenticated UiTM Student Account</p>
                                @else
                                    <p class="text-amber-700 font-bold">Awaiting Electronic Consent</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Deposit Status Footer -->
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs">
                        <span class="text-slate-600">
                            Deposit Verification Status:
                            <strong class="uppercase font-black text-slate-900">{{ $application->deposit_status }}</strong>
                            @if ($application->deposit_verified_at)
                                &bull; Verified on {{ $application->deposit_verified_at->setTimezone('Asia/Kuala_Lumpur')->format('d M Y, h:i A') }}
                            @endif
                        </span>

                        @if ($application->deposit_receipt)
                            <a href="{{ asset('storage/' . $application->deposit_receipt) }}" target="_blank"
                                class="text-purple-700 font-bold hover:underline inline-flex items-center gap-1">
                                <span>View Verified Receipt Slip</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>

                @if ($application->status === 'contract_offered' && Auth::id() === $application->student_id)
                    <!-- Student Agreement Execution Action Box (Hidden during Print) -->
                    <div x-data="{ 
                            consentAgreed: false, 
                            showConfirmModal: false, 
                            submitting: false 
                        }" 
                        class="mt-8 pt-6 border-t border-slate-200 print:hidden space-y-4">
                        
                        <form x-ref="signForm" action="{{ route('rental.applications.sign', $application->id) }}" method="POST"
                            @submit.prevent="if (consentAgreed && !submitting) showConfirmModal = true"
                            class="space-y-4">
                            @csrf
                            <input type="hidden" name="signature_name" value="{{ Auth::user()->name }}">
                            <input type="hidden" name="consent_agreed" value="1">

                            <!-- Consent Checkbox Card (Matches design in prompt image) -->
                            <label class="flex items-start gap-3 p-4 bg-purple-50/50 hover:bg-purple-50/80 border-2 border-purple-200 rounded-2xl cursor-pointer transition">
                                <input type="checkbox" x-model="consentAgreed" required
                                    class="mt-1 rounded text-[#3b0764] focus:ring-purple-600 w-4 h-4 cursor-pointer">
                                <span class="text-xs sm:text-sm text-slate-800 font-medium leading-relaxed">
                                    I confirm that I have read, understood, and voluntarily agree to all the terms, house rules, payment schedules, and deposit forfeiture clauses stipulated above.
                                </span>
                            </label>

                            <!-- Action Buttons Divider & Buttons -->
                            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                                <a href="{{ route('student.accommodation') }}"
                                    class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm rounded-xl transition cursor-pointer">
                                    Cancel
                                </a>
                                <button type="button"
                                    @click="if (consentAgreed) showConfirmModal = true"
                                    :disabled="!consentAgreed"
                                    :class="{'opacity-50 cursor-not-allowed': !consentAgreed, 'hover:bg-[#2e0550] cursor-pointer shadow-md': consentAgreed}"
                                    class="px-6 py-2.5 bg-[#3b0764] text-white font-bold text-xs sm:text-sm rounded-xl transition flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Accept & Execute Agreement</span>
                                </button>
                            </div>
                        </form>

                        <!-- Custom Modern Confirmation Modal (No Native Browser Alert) -->
                        <div x-show="showConfirmModal" x-cloak style="display: none;"
                            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
                            @keydown.escape.window="if (!submitting) showConfirmModal = false">
                            
                            <div @click.away="if (!submitting) showConfirmModal = false"
                                class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-100 space-y-5"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95">
                                
                                <!-- Modal Header -->
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-purple-100 text-[#3b0764] flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                    </div>
                                    <div class="space-y-1">
                                        <h3 class="text-base font-black text-slate-900 tracking-tight">
                                            Confirm Tenancy Agreement Execution
                                        </h3>
                                        <p class="text-xs text-slate-500 leading-relaxed">
                                            Are you sure you want to electronically accept this Tenancy Agreement? This constitutes a legally binding commitment.
                                        </p>
                                    </div>
                                </div>

                                <!-- Summary Details Box -->
                                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/80 space-y-2.5 text-xs">
                                    <div class="flex items-center justify-between border-b border-slate-200/60 pb-2">
                                        <span class="text-slate-500 font-medium">Tenant Signatory</span>
                                        <strong class="text-slate-900">{{ Auth::user()->name }}</strong>
                                    </div>
                                    <div class="flex items-center justify-between border-b border-slate-200/60 pb-2">
                                        <span class="text-slate-500 font-medium">UiTM Student ID</span>
                                        <strong class="text-slate-900 font-mono">{{ $application->student?->student_id ?? '-' }}</strong>
                                    </div>
                                    <div class="flex items-center justify-between border-b border-slate-200/60 pb-2">
                                        <span class="text-slate-500 font-medium">Demised Unit</span>
                                        <strong class="text-[#3b0764]">{{ $application->room?->room_name }}</strong>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-500 font-medium">Required Security Deposit</span>
                                        <strong class="text-emerald-700 font-black text-sm">RM {{ number_format($application->deposit_amount, 2) }}</strong>
                                    </div>
                                </div>

                                <!-- Legal Audit Notice -->
                                <div class="p-3 bg-purple-50/70 border border-purple-200/70 rounded-xl flex items-start gap-2.5 text-[11px] text-purple-900 leading-relaxed">
                                    <svg class="w-4 h-4 text-purple-700 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>
                                        Your electronic acceptance, timestamp, and IP address will be archived in compliance with the Malaysian Electronic Commerce Act 2006.
                                    </span>
                                </div>

                                <!-- Modal Action Buttons -->
                                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                                    <button type="button" @click="showConfirmModal = false" :disabled="submitting"
                                        class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm rounded-xl transition cursor-pointer">
                                        Review Again
                                    </button>
                                    <button type="button"
                                        @click="submitting = true; $refs.signForm.submit()"
                                        :disabled="submitting"
                                        :class="{'opacity-75 cursor-wait': submitting, 'hover:bg-[#2e0550] cursor-pointer shadow-md': !submitting}"
                                        class="px-6 py-2.5 bg-[#3b0764] text-white font-bold text-xs sm:text-sm rounded-xl transition flex items-center gap-2">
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
            </div>

        </div>
    </div>
</x-app-layout>
