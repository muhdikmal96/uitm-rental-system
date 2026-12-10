<x-app-layout>
    <div class="py-7 sm:py-8 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Teal Ocean Portal Header -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 sm:p-7 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="space-y-1.5 min-w-0">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                        Landlord Incident Reports
                    </h1>
                    <p class="text-xs sm:text-sm text-[var(--to-ice)]/85 max-w-2xl leading-relaxed">
                        Investigate confidential student complaints, review submitted evidence, and update report resolutions.
                    </p>
                </div>
                <div class="shrink-0 flex items-center gap-2.5 self-start md:self-center">
                    <div class="text-xs bg-white/10 border border-[var(--to-aqua)]/25 px-4 py-2.5 rounded-2xl font-semibold backdrop-blur-sm">
                        Total Reports: <span class="font-extrabold text-[var(--to-aqua)]">{{ $reports->total() }}</span>
                    </div>
                </div>
            </section>

            <!-- Filters -->
            <div class="card-clay rounded-2xl p-4 animate-enter">
                <form method="GET" action="{{ route('admin.landlord-reports.index') }}" class="flex flex-col sm:flex-row flex-wrap items-center gap-3 w-full">
                    <div class="flex-1 w-full min-w-[200px]">
                        <select name="status" class="w-full appearance-none text-xs rounded-xl border border-[var(--to-border-strong)] bg-[var(--to-surface-tint)] text-[var(--to-deepest)] py-2.5 focus:ring-2 focus:ring-[var(--to-primary)]/20 focus:border-[var(--to-primary)]">
                            <option value="">All Statuses</option>
                            <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted (Pending Review)</option>
                            <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>Under Review</option>
                            <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="dismissed" {{ request('status') === 'dismissed' ? 'selected' : '' }}>Dismissed</option>
                        </select>
                    </div>
                    <div class="flex-1 w-full min-w-[200px]">
                        <select name="category" class="w-full appearance-none text-xs rounded-xl border border-[var(--to-border-strong)] bg-[var(--to-surface-tint)] text-[var(--to-deepest)] py-2.5 focus:ring-2 focus:ring-[var(--to-primary)]/20 focus:border-[var(--to-primary)]">
                            <option value="">All Categories</option>
                            <option value="fraud_misrepresentation" {{ request('category') === 'fraud_misrepresentation' ? 'selected' : '' }}>Fraud or Misrepresentation</option>
                            <option value="safety_concern" {{ request('category') === 'safety_concern' ? 'selected' : '' }}>Safety Concern</option>
                            <option value="harassment" {{ request('category') === 'harassment' ? 'selected' : '' }}>Harassment</option>
                            <option value="payment_deposit_dispute" {{ request('category') === 'payment_deposit_dispute' ? 'selected' : '' }}>Payment / Deposit Dispute</option>
                            <option value="unauthorized_listing" {{ request('category') === 'unauthorized_listing' ? 'selected' : '' }}>Unauthorized Listing</option>
                            <option value="other" {{ request('category') === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-clay-primary w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-bold cursor-pointer">
                        Filter Reports
                    </button>
                    @if(request('status') || request('category'))
                        <a href="{{ route('admin.landlord-reports.index') }}" class="btn-clay-soft px-4 py-2.5 rounded-xl text-xs font-bold text-[var(--to-ink-secondary)]">Reset</a>
                    @endif
                </form>
            </div>

            <!-- Reports Table -->
            <section class="card-clay rounded-3xl overflow-hidden animate-enter">
                @if($reports->isEmpty())
                    <div class="p-12 text-center text-[var(--to-ink-muted)]">
                        <p class="font-bold text-[var(--to-deepest)] text-sm">No incident reports match criteria.</p>
                        <p class="text-xs mt-1">New student reports will appear here once submitted.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs divide-y divide-[var(--to-border)]/70">
                            <thead class="bg-[var(--to-well)]/70 text-[var(--to-ink-secondary)] font-bold border-b border-[var(--to-border)]">
                                <tr>
                                    <th class="px-5 py-3.5">Reference</th>
                                    <th class="px-4 py-3.5">Target Landlord</th>
                                    <th class="px-4 py-3.5">Reporting Student</th>
                                    <th class="px-4 py-3.5">Category</th>
                                    <th class="px-4 py-3.5">Evidence</th>
                                    <th class="px-4 py-3.5">Status</th>
                                    <th class="px-4 py-3.5">Submitted</th>
                                    <th class="px-5 py-3.5 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[var(--to-border)]/70">
                                @foreach($reports as $report)
                                    <tr class="hover:bg-[var(--to-surface-tint)] transition">
                                        <td class="px-5 py-4 font-mono text-xs text-[var(--to-deep)] font-bold">
                                            {{ substr($report->reference, 0, 8) }}...
                                        </td>
                                        <td class="px-4 py-4 font-semibold text-[var(--to-deepest)]">
                                            {{ $report->landlord->name ?? 'Unknown Landlord' }}
                                        </td>
                                        <td class="px-4 py-4 text-[var(--to-ink-secondary)]">
                                            {{ $report->reporter->name ?? 'Unknown Student' }}
                                        </td>
                                        <td class="px-4 py-4 font-medium text-[var(--to-ink-secondary)]">
                                            {{ ucwords(str_replace('_', ' ', $report->category)) }}
                                        </td>
                                        <td class="px-4 py-4 text-[var(--to-ink-muted)]">
                                            {{ $report->evidence->count() }} file(s)
                                        </td>
                                        <td class="px-4 py-4">
                                            @if($report->status === 'submitted')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-200">Submitted</span>
                                            @elseif($report->status === 'under_review')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-100 text-sky-800 border border-sky-200">Under Review</span>
                                            @elseif($report->status === 'resolved')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">Resolved</span>
                                            @elseif($report->status === 'dismissed')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[var(--to-well)] text-[var(--to-ink-secondary)] border border-[var(--to-border)]">Dismissed</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 text-[var(--to-ink-muted)]">
                                            {{ $report->submitted_at ? $report->submitted_at->format('d/m/Y') : '-' }}
                                        </td>
                                        <td class="px-5 py-4 text-right">
                                            <a href="{{ route('admin.landlord-reports.show', $report) }}"
                                                class="btn-clay-soft px-3.5 py-2 rounded-xl text-[var(--to-deep)] font-bold text-xs inline-flex items-center gap-1.5 whitespace-nowrap">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                                </svg>
                                                <span>Inspect</span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($reports->hasPages())
                        <div class="p-4 border-t border-[var(--to-border)]">
                            {{ $reports->links() }}
                        </div>
                    @endif
                @endif
            </section>

        </div>
    </div>
</x-app-layout>
