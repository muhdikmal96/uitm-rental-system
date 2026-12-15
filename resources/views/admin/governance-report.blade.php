<x-app-layout>
    <div class="py-7 sm:py-8 min-h-screen print:py-0 print:min-h-0">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 print:max-w-none print:px-0 print:space-y-4">

            <!-- Top Control Bar (Hidden on Print) -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 print:hidden">
                <div class="space-y-1 min-w-0">
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">
                        URHP Governance Reports
                    </h1>
                    <p class="text-xs text-[var(--to-ice)]/85">
                        Generate an official A4 monthly governance summary for UiTM HEP submission.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-center">
                    <form method="GET" action="{{ route('admin.reports') }}" class="flex items-center">
                        <input type="month" name="month"
                            value="{{ $selectedMonth }}"
                            onchange="this.form.submit()"
                            aria-label="Select Report Month"
                            class="rounded-xl border border-white/25 bg-white/10 hover:bg-white/15 text-white text-xs font-semibold px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-[var(--to-aqua)] transition-colors cursor-pointer [color-scheme:dark]">
                    </form>

                    <a href="{{ route('admin.reports', ['scope' => 'all']) }}" class="text-sm underline">All time</a>
                    <a href="{{ route('admin.export.csv', ['month' => $isAllTime ? 'all' : $selectedMonth]) }}" class="text-sm underline">CSV</a>
                    <button type="button" onclick="window.print()"
                        class="btn-clay-primary inline-flex items-center gap-2 px-4 py-2.5 font-bold text-xs rounded-xl cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Save PDF</span>
                    </button>
                </div>
            </section>
            <p class="text-sm">Figures show the current status of records created or submitted during the selected period.</p>

            <!-- Secondary Excel Export Bar (Hidden on Print) -->
            <div class="flex items-center justify-between text-xs text-[var(--to-ink-muted)] px-1 print:hidden">
                <span>Showing report for: <strong class="text-[var(--to-deepest)]">{{ $periodLabel }}</strong></span>
                <a href="{{ route('admin.export.excel', ['month' => $isAllTime ? 'all' : $selectedMonth]) }}" download data-no-loader
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-[var(--to-border)] hover:border-[var(--to-primary)] text-[var(--to-deep)] font-bold shadow-2xs transition-colors">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Export Excel (.xlsx)</span>
                </a>
            </div>

            <!-- Official A4 Paper Sheet -->
            <article class="card-clay bg-white rounded-3xl p-6 sm:p-10 space-y-8 border border-[var(--to-border)] print:shadow-none print:border-0 print:rounded-none print:p-0">

                <!-- Official Letterhead -->
                <header class="border-b-2 border-[#062C30] pb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl bg-[#F4FBFB] border border-[#C5E4E0] p-2 flex items-center justify-center shrink-0">
                            <img src="{{ asset('images/favicon-uitm.png') }}" alt="UiTM Crest" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#0B6B6E]">
                                Universiti Teknologi MARA (UiTM)
                            </p>
                            <h2 class="text-base sm:text-lg font-black text-[#062C30]">
                                Unit Residensi &amp; Hospitaliti Pelajar (URHP)
                            </h2>
                            <p class="text-xs text-[#4C7175]">
                                UiTM Cawangan Melaka Kampus Jasin &bull; Off-Campus Housing Governance
                            </p>
                        </div>
                    </div>

                    <div class="text-left sm:text-right text-xs space-y-0.5 shrink-0">
                        <p class="font-extrabold text-[#062C30] uppercase tracking-wide">
                            URHP Monthly Governance Report
                        </p>
                        <p class="text-[#4C7175]">
                            Period: <strong class="text-[#062C30]">{{ $periodLabel }}</strong>
                        </p>
                        <p class="text-[#4C7175]">
                            Generated: {{ now('Asia/Kuala_Lumpur')->format('d M Y, h:i A') }}
                        </p>
                    </div>
                </header>

                <!-- Executive Summary Grid -->
                <section class="space-y-3">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0B6B6E]">
                        1. Executive Summary ({{ $periodLabel }})
                    </h3>
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                        <div class="p-3.5 rounded-2xl bg-[#F4FBFB] border border-[#D7EAE7]">
                            <p class="text-[11px] font-semibold text-[#4C7175]">Verified Properties</p>
                            <p class="text-2xl font-black text-[#062C30] tabular-nums mt-1">{{ $verifiedPropertiesCount }}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#FFFBEB] border border-[#FDE68A]">
                            <p class="text-[11px] font-semibold text-[#92400E]">Pending Queue</p>
                            <p class="text-2xl font-black text-[#78350F] tabular-nums mt-1">{{ $pendingPropertiesCount }}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#F4FBFB] border border-[#D7EAE7]">
                            <p class="text-[11px] font-semibold text-[#4C7175]">Active Landlords</p>
                            <p class="text-2xl font-black text-[#062C30] tabular-nums mt-1">{{ $activeLandlordsCount }}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#ECFDF5] border border-[#A7F3D0]">
                            <p class="text-[11px] font-semibold text-[#065F46]">Active Tenancies</p>
                            <p class="text-2xl font-black text-[#064E3B] tabular-nums mt-1">{{ $activeTenanciesCount }}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#FFF1F2] border border-[#FECDD3] col-span-2 sm:col-span-1">
                            <p class="text-[11px] font-semibold text-[#9F1239]">Incident Reports</p>
                            <p class="text-2xl font-black text-[#881337] tabular-nums mt-1">{{ $incidentReportsCount }}</p>
                        </div>
                    </div>
                </section>

                <!-- Properties Overview Table -->
                <section class="space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0B6B6E]">
                            2. Registered Off-Campus Properties ({{ $properties->count() }})
                        </h3>
                    </div>

                    @if ($properties->isEmpty())
                        <div class="p-6 rounded-2xl bg-[#F8FAFC] border border-dashed border-[#CBD5E1] text-center text-xs text-[#64748B]">
                            No properties were registered during {{ $periodLabel }}.
                        </div>
                    @else
                        <div class="overflow-x-auto border border-[#D7EAE7] rounded-2xl">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-[#EEF8F7] text-[#062C30] border-b border-[#D7EAE7]">
                                        <th class="py-2.5 px-3 font-extrabold">Property Title</th>
                                        <th class="py-2.5 px-3 font-extrabold">Landlord</th>
                                        <th class="py-2.5 px-3 font-extrabold text-right">Rent (RM)</th>
                                        <th class="py-2.5 px-3 font-extrabold text-center">Tenants</th>
                                        <th class="py-2.5 px-3 font-extrabold text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E2E8F0]">
                                    @foreach ($properties as $prop)
                                        <tr class="break-inside-avoid">
                                            <td class="py-2.5 px-3">
                                                <p class="font-bold text-[#062C30]">{{ $prop->title }}</p>
                                                <p class="text-[11px] text-[#64748B] max-w-xs break-words">{{ $prop->address }}</p>
                                            </td>
                                            <td class="py-2.5 px-3 text-[#334155]">
                                                {{ $prop->landlord?->name ?? 'Unknown' }}
                                            </td>
                                            <td class="py-2.5 px-3 text-right font-semibold tabular-nums text-[#062C30]">
                                                {{ number_format((float) $prop->monthly_rent, 2) }}
                                            </td>
                                            <td class="py-2.5 px-3 text-center tabular-nums font-bold text-[#0B6B6E]">
                                                {{ $prop->active_tenants_count }}
                                            </td>
                                            <td class="py-2.5 px-3 text-center">
                                                @php
                                                    $propBadge = match($prop->status) {
                                                        'verified' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                                        'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
                                                        default => 'bg-rose-50 text-rose-800 border-rose-200',
                                                    };
                                                @endphp
                                                <span class="inline-block px-2 py-0.5 rounded-full border text-[10px] font-bold uppercase {{ $propBadge }}">
                                                    {{ $prop->status }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                <!-- Landlord Incident Reports Table -->
                <section class="space-y-3">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0B6B6E]">
                        3. Landlord Incident &amp; Compliance Reports ({{ $reports->count() }})
                    </h3>

                    @if ($reports->isEmpty())
                        <div class="p-6 rounded-2xl bg-[#F8FAFC] border border-dashed border-[#CBD5E1] text-center text-xs text-[#64748B]">
                            No landlord incident reports were filed during {{ $periodLabel }}.
                        </div>
                    @else
                        <div class="overflow-x-auto border border-[#D7EAE7] rounded-2xl">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-[#EEF8F7] text-[#062C30] border-b border-[#D7EAE7]">
                                        <th class="py-2.5 px-3 font-extrabold">Reference</th>
                                        <th class="py-2.5 px-3 font-extrabold">Category</th>
                                        <th class="py-2.5 px-3 font-extrabold">Landlord / Property</th>
                                        <th class="py-2.5 px-3 font-extrabold text-center">Status</th>
                                        <th class="py-2.5 px-3 font-extrabold text-right">Submitted</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E2E8F0]">
                                    @foreach ($reports as $rep)
                                        <tr class="break-inside-avoid">
                                            <td class="py-2.5 px-3 font-mono text-[11px] text-[#062C30]">
                                                {{ \Illuminate\Support\Str::limit($rep->reference, 14) }}
                                            </td>
                                            <td class="py-2.5 px-3 text-[#334155]">
                                                {{ ucwords(str_replace('_', ' ', $rep->category)) }}
                                            </td>
                                            <td class="py-2.5 px-3">
                                                <p class="font-bold text-[#062C30]">{{ $rep->landlord?->name ?? 'Unknown' }}</p>
                                                <p class="text-[11px] text-[#64748B]">{{ $rep->property?->title ?? 'General Account Report' }}</p>
                                            </td>
                                            <td class="py-2.5 px-3 text-center">
                                                @php
                                                    $repBadge = match($rep->status) {
                                                        'resolved' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                                        'dismissed' => 'bg-slate-100 text-slate-700 border-slate-200',
                                                        'under_review' => 'bg-amber-50 text-amber-800 border-amber-200',
                                                        default => 'bg-rose-50 text-rose-800 border-rose-200',
                                                    };
                                                @endphp
                                                <span class="inline-block px-2 py-0.5 rounded-full border text-[10px] font-bold uppercase {{ $repBadge }}">
                                                    {{ str_replace('_', ' ', $rep->status) }}
                                                </span>
                                            </td>
                                            <td class="py-2.5 px-3 text-right tabular-nums text-[#64748B]">
                                                {{ $rep->submitted_at ? $rep->submitted_at->format('d M Y') : '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                <!-- System-Generated Footer -->
                <footer class="pt-5 border-t border-[#D7EAE7] text-center text-[11px] text-[#64748B] break-inside-avoid">
                    This is a computer-generated governance report from the UiTM NR Housing Portal &mdash; no physical signature is required.
                </footer>

            </article>
        </div>
    </div>

    <style>
        @page {
            size: A4;
            margin: 14mm;
        }
        @media print {
            nav, aside, header.app-header, .print\:hidden {
                display: none !important;
            }
            body, .min-h-screen {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</x-app-layout>
