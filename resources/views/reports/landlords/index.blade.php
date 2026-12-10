<x-app-layout>
    <div class="py-7 sm:py-8 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Breadcrumb Navigation -->
            <nav class="flex items-center gap-2 text-xs text-[var(--to-ink-muted)] font-medium">
                <a href="{{ route('dashboard') }}" class="hover:text-[var(--to-deep)] transition-colors">Dashboard</a>
                <span class="text-[var(--to-border-strong)]">/</span>
                <span class="text-[var(--to-ink)] font-bold">Landlord Reports</span>
            </nav>

            <!-- Teal Ocean Header Banner -->
            <section class="hero-ocean animate-enter rounded-3xl p-6 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">Submitted Landlord Reports</h1>
                    <p class="text-xs sm:text-sm text-[var(--to-ice)]/85 mt-1">
                        Track the review status and investigation outcomes of your confidential reports.
                    </p>
                </div>
            </section>

            <!-- Reports Table -->
            <section class="card-clay animate-enter animate-enter-delay-1 overflow-hidden">
                @if($reports->isEmpty())
                    <div class="p-12 text-center space-y-3">
                        <div class="w-14 h-14 rounded-2xl bg-[var(--to-ice)] border border-[var(--to-border-strong)] flex items-center justify-center text-[var(--to-deep)] mx-auto">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h2 class="text-base font-extrabold text-[var(--to-ink)]">No reports filed</h2>
                        <p class="text-xs sm:text-sm text-[var(--to-ink-muted)]">You have not submitted any complaints against landlords.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[var(--to-border)] text-left text-sm">
                            <thead class="bg-[var(--to-surface-tint)] text-xs font-bold text-[var(--to-ink-secondary)]">
                                <tr>
                                    <th class="px-6 py-3.5">Reference</th>
                                    <th class="px-6 py-3.5">Reported Landlord</th>
                                    <th class="px-6 py-3.5">Category</th>
                                    <th class="px-6 py-3.5">Status</th>
                                    <th class="px-6 py-3.5">Submitted At</th>
                                    <th class="px-6 py-3.5 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[var(--to-border)]/70 text-[var(--to-ink-secondary)]">
                                @foreach($reports as $report)
                                    <tr class="hover:bg-[var(--to-surface-tint)] transition-colors">
                                        <td class="px-6 py-4 font-mono text-xs text-[var(--to-ink-muted)] tabular-nums">
                                            {{ substr($report->reference, 0, 8) }}...
                                        </td>
                                        <td class="px-6 py-4 font-bold text-[var(--to-ink)]">
                                            {{ $report->landlord->name ?? 'Unknown Landlord' }}
                                        </td>
                                        <td class="px-6 py-4 text-xs font-semibold text-[var(--to-ink-secondary)]">
                                            {{ ucwords(str_replace('_', ' ', $report->category)) }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @php
                                                $statusTime = match ($report->status) {
                                                    'resolved', 'dismissed' => $report->resolved_at ?? $report->updated_at,
                                                    'under_review' => $report->reviewed_at ?? $report->updated_at,
                                                    default => null,
                                                };
                                            @endphp
                                            @if($report->status === 'submitted')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-900 border border-amber-200">Submitted</span>
                                            @elseif($report->status === 'under_review')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-[var(--to-ice)] text-[var(--to-deepest)] border border-[var(--to-border-strong)]">Under Review</span>
                                            @elseif($report->status === 'resolved')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-900 border border-emerald-200">Resolved</span>
                                            @elseif($report->status === 'dismissed')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-[var(--to-well)] text-[var(--to-ink-muted)] border border-[var(--to-border)]">Dismissed</span>
                                            @endif
                                            @if($statusTime)
                                                <span class="block text-[11px] text-[var(--to-ink-muted)] mt-1 tabular-nums">
                                                    {{ $statusTime->setTimezone('Asia/Kuala_Lumpur')->format('d/m/Y H:i') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-xs text-[var(--to-ink-muted)] tabular-nums">
                                            {{ $report->submitted_at ? $report->submitted_at->format('d/m/Y H:i') : '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('landlord-reports.show', $report) }}" class="text-xs font-bold text-[var(--to-deep)] hover:text-[var(--to-primary)] transition-colors">
                                                View Details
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
